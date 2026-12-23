# Facts to verify before (or soon after) launch

Review 2026-10-05: some assumptions and dated statements below are already present
in legacy guides, blog and calculators. They are not newly verified business facts.
The review preserves useful tools and articles but keeps publication noindex pending
current primary-source checks. The historical claim that nothing was visible was inaccurate.
Service/city pages no longer promise staff, coverage, finance or visits. Owner confirmed
WhatsApp +595 992 279599; legal operator, CRM receipt and coverage remain pending.

Primary safety sources checked: ANDE https://www.ande.gov.py/interna.php?id=355
(2012 professional intervention guidance), https://www.ande.gov.py/interna.php?id=13011
(2024 infrastructure warning), https://www.ande.gov.py/interna.php?id=5362
(matriculated electrician role), https://www.ande.gov.py/informaciones_utiles.php.
These do not certify this site's staff. Historical financing/maintenance/travel rows
are research questions, not currently available offers. Recheck dates and legislation.

| # | Fact | Where it would go | Source to check |
|---|---|---|---|
| 1 | ANDE residential tariff per kWh by band (Pliego Nº 21, act. 27-11-2024) and IVA treatment | `lib/market/py.php` `energia` → lets the calculators pre-fill a price per kWh; blog `tarifa-ande-explicada` | ande.gov.py/tarifas_vigentes.php, PLIEGO21.pdf |
| 2 | Pending ANDE tariff reform (ABC 2025-11-04 proposal; 2026 study up to +45,6 %) | blog `tarifa-ande-explicada` update | abc.com.py, ANDE press |
| 3 | Surplus compensation under Decreto 6034/2026 (net metering vs net billing, price) | guide `autogeneracion-ley-7599-que-cambia`, solar calculator payback | ABC 2026-05-30 "ANDE define cómo comprará energía solar", ANDE reglamento |
| 4 | Autogenerador registration steps, fees and timelines at the ANDE | guide above, service `medidor-ande-tramites` | ANDE |
| 5 | Aumento de carga / cambio a trifásica requisitos and costs | guide `como-pedir-aumento-de-carga-ande` | ANDE |
| 6 | Asunción monthly irradiation min/max (calculator uses 4,9 kWh/m²·día annual mean) | `lib/market/py.php` `energia.solar` | globalsolaratlas.info, PVGIS |
| 7 | Appliance wattages (heladera, freezer, portón, 24.000 BTU AC are proxies) | `lib/market/py.php` `energia.equipos` | manufacturer labels sold in PY |
| 8 | Solar/generator price figures quoted from 2026 press (G. 12,5 M; USD 10–15 k; G. 4,2 M; G. 47 M) — refresh every 6 months | services `paneles-solares`, `generadores`, 2 guides, 2 articles | ABC, Prensa Mercosur, La Tribuna 2026-02-25 |
| 9 | Solar financing partner: bank/financiera name, rate, term, down payment, required documents | service `paneles-solares-en-cuotas` (today it names no lender and says "consulte las condiciones vigentes") | the partner's own product sheet, once signed (plan.md §5 #16) |
| 10 | Maintenance-plan prices and visit frequency per equipment set (tablero, generador, paneles, UPS) | service `planes-de-mantenimiento` (today "se cotiza según los equipos incluidos") | Anton / partner crews' price list |
| 11 | Travel cost and minimum project size for Pedro Juan Caballero, Villarrica, Concepción and the Chaco | zone pages `/electricista/<ciudad>/` (today: quoted by WhatsApp, installation in a coordinated trip) | Anton / partner crews |

## Checked on 2026-12-23

- Row 1: residential prices, single price for the whole month's use, public lighting, minimum use and social-tariff discounts were read in the ANDE's Pliego 21 (version of November 2024). Used in `blog/tarifa-ande-explicada`. The earlier text described progressive blocks and was wrong.
- Row 2: press (Ahendu, November 2026) reports no tariff change for one year. Recheck by November 2027 or when the ANDE publishes a new version.
- Damage claims for appliances: ANDE form `Averia electrodomesticos.pdf` (undated; it lists requirements and exclusions).
- Electrician licence: ANDE `requisitos_examen_de_matriculacion_de_electricstas.pdf` (categories A to E, card).
- ANDE outage channels 160 and WhatsApp 0962 160 160: ABC Color, June 2025 and March 2026. The ANDE's own service pages show a CAPTCHA and were not opened.
- Search volumes: Google Keyword Planner exports for Paraguay in Anton's Keyword Library (`ande factura` 22,200 and `ande nis` 14,800 a month).
