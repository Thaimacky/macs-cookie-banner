#!/usr/bin/env bash
# Umstellungstest 1.6.0 (ADR-50) auf der lokalen Testseite: je eine Installation mit
# "full" gespeichert, "icon", "hero" und ohne reopen_style. Erwartung: nur "full" -> "hero",
# Stempel gesetzt, ein zweiter Lauf aendert nichts, spaetere Wahl bleibt.
# Aufruf: bash tests/migration-160.sh "<Pfad zu _testumgebung>"
T="${1:?Pfad zur Testumgebung}"
wp(){ "$T/php/php.exe" -c "$T/php/php.ini" "$T/wp-cli.phar" --path="$T/site/wordpress" "$@" 2>/dev/null; }
fail=0
ver="$(wp eval 'echo MCB_VERSION;')"   # Stempel = installierte Version (ab 1.6.0)
state(){ wp eval '$o=get_option("lscc_options"); echo (array_key_exists("reopen_style",$o)?$o["reopen_style"]:"(fehlt)"),"|",get_option("mcb_reopen_hero_migrated"),"|",get_option("mcb_reopen_hero_notice"),"|",$o["banner_title"],"|",$o["reopen_position"],"|",(int)$o["reopen_offset_y"],"|",(isset($o["reopen_rest"])?var_export($o["reopen_rest"],true):"-"),"|",(isset($o["reopen_compact_threshold"])?$o["reopen_compact_threshold"]:"-");'; }
for variant in full icon hero none; do
  wp eval '$o=array("banner_title"=>"Titel-'"$variant"'","reopen_position"=>"bottom-left","reopen_offset_y"=>40,"primary_button_color"=>"#0055aa","reopen_rest"=>false,"reopen_compact_threshold"=>250); if("'"$variant"'"!=="none"){$o["reopen_style"]="'"$variant"'";} update_option("lscc_options",$o); delete_option("mcb_reopen_hero_migrated"); delete_option("mcb_reopen_hero_notice");'
  before="$(state)"            # dieser Aufruf laedt das Plugin -> Umstellung laeuft (erster Lauf)
  wp eval 'echo "";'            # zweiter Lauf
  after2="$(state)"
  case $variant in full) want="hero";; none) want="(fehlt)";; *) want="$variant";; esac
  style1="${before%%|*}"; style2="${after2%%|*}"
  rest1="$(echo "$before" | cut -d'|' -f4-)"
  ok=1
  [ "$style1" = "$want" ] || ok=0
  [ "$style2" = "$want" ] || ok=0
  [ "$(echo "$before" | cut -d'|' -f2)" = "$ver" ] || ok=0
  [ "$rest1" = "Titel-$variant|bottom-left|40|false|250" ] || ok=0
  if [ "$variant" = "full" ] || [ "$variant" = "none" ]; then [ "$(echo "$before" | cut -d'|' -f3)" = "1" ] || ok=0; else [ -z "$(echo "$before" | cut -d'|' -f3)" ] || ok=0; fi
  [ $ok = 1 ] && echo "OK   $variant: nach Update [$before] | zweiter Lauf [$after2]" || { echo "FAIL $variant: nach Update [$before] | zweiter Lauf [$after2]"; fail=1; }
done
# Spaetere Wahl wird nie mehr ueberschrieben: "full" ausdruecklich wieder waehlen, Plugin neu laden.
wp eval '$o=get_option("lscc_options"); $o["reopen_style"]="full"; update_option("lscc_options",$o);'
wp eval 'echo "";'
s="$(state)"; [ "${s%%|*}" = "full" ] && echo "OK   spaetere Wahl full bleibt: [$s]" || { echo "FAIL spaetere Wahl: [$s]"; fail=1; }
# Effektive Darstellung ohne reopen_style = hero (Lesen, ohne Schreiben)
eff="$(wp eval '$o=get_option("lscc_options"); unset($o["reopen_style"]); $s=Macs_Cookie_Banner::sanitize_options($o); echo $s["reopen_style"],"|",var_export($s["reopen_hero_auto"],true);')"
[ "$eff" = "hero|false" ] && echo "OK   ohne reopen_style wird als hero gelesen (Hero-Erkennung aus): $eff" || { echo "FAIL Lesen ohne reopen_style: $eff"; fail=1; }
neu="$(wp eval '$s=Macs_Cookie_Banner::sanitize_options(Macs_Cookie_Banner::get_recommended_defaults()); echo $s["reopen_style"],"|",var_export($s["reopen_hero_auto"],true),"|",$s["reopen_compact_threshold"],"|",var_export($s["reopen_compact_expand"],true),"|",$s["reopen_compact_size"];')"
[ "$neu" = "hero|false|100|true|44" ] && echo "OK   Neuinstallation: $neu" || { echo "FAIL Neuinstallation: $neu"; fail=1; }
exit $fail
