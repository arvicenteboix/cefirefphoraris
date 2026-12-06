# CEFIRE Horaris

Aplicació intranet per a gestionar els horaris, les guàrdies, les compensacions,
els permisos, les visites i les incidències del CEFIRE de Formació Professional.

## Pila tecnològica

| Capa | Tecnologia |
|---|---|
| Backend | Laravel 12 sobre PHP 8.4 (Laradock) |
| Base de dades | MySQL 8.4 |
| Frontend | Vue 2.7 compilat amb Vite 7 (`@vitejs/plugin-vue2`) |
| UI | UIkit 3 + FontAwesome 6 (subconjunt solid/brands ~2 KB) |
| Gràfics i calendaris | vue-chartjs / Chart.js 2, vue-simple-calendar 5, v-calendar 2 |
| Temps real | Pusher (opcional; sense credencials funciona igualment) |

## Instal·lació

```bash
docker compose up -d nginx mysql php-fpm workspace
docker compose exec workspace bash -lc "cd /var/www && bash instalar.sh"
```

`instalar.sh` fa: `composer install`, genera la clau, executa les migracions i els
seeds, compila els assets amb Vite i deixa les caches netes.

### Accés

* Usuari per defecte: `admin@admin` / `CHANGE_ME`
* Adreça: <http://localhost>

## Configuració

Copia `.env.example` a `.env`. Les variables rellevants:

| Variable | Descripció |
|---|---|
| `DB_*` | Connexió MySQL (host `mysql` dins de Laradock) |
| `PUSHER_APP_ID/KEY/SECRET` | Credencials de Pusher. Si es deixen buides, l'aplicació funciona sense temps real |
| `INTRANET_*_URL` | Enllaços interns que es mostren a la portada |

## Estructura

```
app/
├── app/Http/Controllers/   Controladors (rutes amb [Classe::class, 'metode'])
├── resources/js/           Entrada Vite (app.js) i components Vue 2
├── resources/js/store/     Cache reactiva de les dades d'horari per mes
├── resources/sass/         _tokens.scss (paleta) + app.scss (tema UIkit)
├── public/img/             Imatges del web en WebP
├── routes/web.php          Rutes web
└── instalar.sh             Script d'instal·lació dins el contenidor
```

## Notes de manteniment

* **Paleta:** tots els colors passen per `resources/sass/_tokens.scss`
  (variables SCSS + custom properties `--cf-*`). Els components Vue consumeixen
  les custom properties, de manera que el color es pot canviar en un sol lloc.
* **Contraste:** les set categories (CEFIRE, COMPENSA, GUARDIA, VISITA, CURS,
  PERMÍS, INCIDÈNCIA) compleixen WCAG AA (>= 4.5:1) sobre el seu fons.
* **Càrrega diferida:** els components Vue es registren de manera asíncrona
  (`import.meta.glob`), pdfmake, Chart.js, v-calendar i Pusher només es
  descarreguen quan es necessiten.
* **Tooltips:** tots els tooltips són d'UIkit (`data-uk-tooltip`); Bootstrap i
  jQuery ja no s'utilitzen.
* **Icones:** FontAwesome 6 amb prefix de estil explícit (`fa-solid`, `fa-brands`).
  Els iconos que eren de FA4 (`fa-cogs`) o de la versió Pro (`fa-bed-pulse`)
  s'han substituït per equivalents gratuïts.
* **Dades del calendari:** la vista d'horari ja no fa una petició per targeta.
  `GET /dia_mes/{any}/{mes}` retorna el mes sencer en una sola resposta
  (matí i vesprada per dia) i `resources/js/store/horari.js` en guarda la
  cache; els endpoints individuals `dia_tot` i `dia_*` es mantenen per
  compatibilitat. Un mes es demana una sola vegada (2 com a màxim si la
  setmana creua el canvi de mes).
* **Esqueletos de càrrega:** mentre arriba el mes es mostra un esquelet
  (`.cf-skeleton`) en lloc de targetes buides.
* **Botonera del dia:** accessible amb teclat (la targeta rep el focus i la
  botonera es mostra) i en pantalles tàctils o estretes (< 960 px) es mostra
  sempre en fila a dalt de la targeta. En mòbils (< 640 px) els dies s'apilen.
* **Caches del servidor (nginx):** `/build/` i `/fonts/` un any
  (`immutable`), `/img/` 30 dies i `/css/` 7 dies.
* **Icones del navegador:** `favicon.svg` (vectorial) amb alternatives
  `favicon.ico` / `favicon-32.png` / `apple-touch-icon.png`.
* **Portada (landing):** reescrita completament (`layouts/landing.blade.php` +
  `landing.scss`): hero amb gràfics abstractes CSS/SVG (sense imatges externes),
  6 targetes `.landing-card` amb l'animació `.effect04` conservada, paleta
  gris càlida (`stone`), 0 JS a la càrrega inicial. Payload: ~7 KB CSS gzip.
* **Paleta:** migració a escala gris càlida (`stone`): accent `#43403a`,
  hover `#1e1c19`, fons `#faf9f7`. Totes les 7 categories de xips (chips)
  desaturades amb tost cálid, **WCAG AA ≥ 4.5:1** verificades.
* **Icones:** subset FontAwesome 6 (22 glifs reals usats) a
  `resources/sass/_icons.scss` (~2 KB) + webfonts copiats a `public/build/webfonts/`
  per Vite. Eliminats 84 KB innecessaris del bundle anterior.
* **Optimització de payload:** app CSS 272 KB → 272 KB (abans 276 KB);
  landing CSS independent 7 KB gzip; JS inicial 418 KB gzip 146 KB (sense
  pdfmake/vfs_fonts/Chart.js/v-calendar/Pusher que romanen lazy).

## Verificació

```bash
docker compose exec workspace bash -lc "cd /var/www && php artisan test"
```

Les proves inclouen `tests/Feature/DiaMesTest.php`, que comprova que
`/dia_mes` requereix autenticació, retorna tots els dies del mes, separa
correctament matí i vesprada i rebuta dates invàlides.

