module.exports = {
  extends: [
    'stylelint-config-standard',
    'stylelint-config-recommended-scss',
    'stylelint-config-tailwindcss',
  ],
  rules: {
    'at-rule-no-unknown': [
      true,
      {
        ignoreAtRules: [
          'apply',
          'screen',
          'responsive',
          'variants',
          'layer',
          'tailwind',
          'use',
          'forward',
          'import',
        ],
      },
    ],
    'scss/at-rule-no-unknown': null,
    'rule-empty-line-before': null,
    'at-rule-empty-line-before': null,
    'declaration-empty-line-before': null,
    'block-no-empty': null,
    'no-descending-specificity': null,
    'font-family-name-quotes': null,
    'no-invalid-position-at-import-rule': null,
    'declaration-block-no-redundant-longhand-properties': null,
    'media-feature-range-notation': null,
    'selector-class-pattern': null,
    'length-zero-no-unit': null,
    'no-empty-source': null,
    'string-quotes': null, // Verwijder regelstring fouten
    indentation: null, // Schakel "indentation" regel uit
    'declaration-block-no-duplicate-properties': null, // Vermijd fouten met duplicate properties
  },
};
