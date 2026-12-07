**kirby 4 janey :-)**

**dependencies**

- php >= 8.0
- composer — php dependency manager
- node.js & npm — for front-end asset compilation
- imagemagick — used by Kirby for image thumbnails (webp/avif)

**setup**

```bash
# install php dependencies
composer install

# install node dependencies
npm install

# start the local dev server (localhost:8000)
composer start
```

**development**

```bash
# watch for asset changes (js/scss)
npm run watch

# build assets for production
npm run build
```

assets are compiled from `assets/` into `dist/assets/` via webpack:

- js → `dist/assets/js/main.bundle.js`
- css → `dist/assets/css/bundle.css`

**dev dependencies (npm)**

| package                 | purpose                      |
| ----------------------- | ---------------------------- |
| webpack                 | module bundler               |
| webpack-cli             | webpack cli                  |
| sass                    | sass compiler                |
| sass-loader             | webpack sass integration     |
| css-loader              | css module resolution        |
| style-loader            | inject css into dom          |
| mini-css-extract-plugin | extract css to separate file |

**stack**

- kirby
- webpack for bundling
- scss for styles

---

© johhhn 2026
