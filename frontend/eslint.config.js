import js from '@eslint/js'
import globals from 'globals'
import reactHooks from 'eslint-plugin-react-hooks'
import reactRefresh from 'eslint-plugin-react-refresh'
import { defineConfig, globalIgnores } from 'eslint/config'

export default defineConfig([
  globalIgnores(['dist']),
  {
    files: ['**/*.{js,jsx}'],
    extends: [
      js.configs.recommended,
      reactHooks.configs.flat.recommended,
      reactRefresh.configs.vite,
    ],
    languageOptions: {
      globals: globals.browser,
      parserOptions: { ecmaFeatures: { jsx: true } },
    },
    rules: {
      // Conseils d'optimisation pour le React Compiler, que JefNet n'utilise pas :
      // ils restent affichés en avertissement, sans bloquer le pipeline.
      'react-hooks/static-components': 'warn',
      'react-hooks/set-state-in-effect': 'warn',
      'react-hooks/refs': 'warn',
      'react-hooks/immutability': 'warn',
      // Ne concerne que le rechargement à chaud en développement, pas l'application livrée.
      'react-refresh/only-export-components': 'warn',
    },
  },
  {
    // fichiers de routage : pages chargées à la demande (lazy), pas de rechargement à chaud à garder
    files: ['src/routes/**/*.{js,jsx}'],
    rules: { 'react-refresh/only-export-components': 'off' },
  },
])