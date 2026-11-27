/**
 * Stylelint: catches CSS mistakes and enforces the conventions in docs/conventions.md.
 *   npm run lint:css
 */
export default {
	extends: ['stylelint-config-standard-scss'],
	ignoreFiles: ['ui/**', 'node_modules/**'],
	rules: {
		// WordPress classes use BEM (wp-block-button__link); our own short classes are kebab-case.
		'selector-class-pattern': null,
		// Nested component styles read top-down; ordering by specificity would scatter them.
		'no-descending-specificity': null,
		// The type() mixin and tokens produce these; the values come from theme.json.
		'declaration-block-no-redundant-longhand-properties': null,
		'scss/at-mixin-argumentless-call-parentheses': null,
		'scss/dollar-variable-empty-line-before': null,
		'scss/double-slash-comment-empty-line-before': null,
		'scss/comment-no-empty': null,
		// Container names and token maps are written as plain identifiers.
		'value-keyword-case': ['lower', { ignoreFunctions: ['oklch', 'var'], camelCaseSvgKeywords: true }],
		'custom-property-empty-line-before': null,
		'declaration-empty-line-before': null,
		// Theme rules: no raw hex colours in components (use role()/color()), with documented exceptions.
		'color-no-hex': [true, { severity: 'warning' }],
		'declaration-no-important': [true, { severity: 'warning' }],
		// WordPress names its variables --wp--preset--…; container names come from mixin arguments.
		'custom-property-pattern': null,
		'container-name-pattern': null,
		// Formatting is Prettier's job; Stylelint checks correctness.
		'at-rule-empty-line-before': null,
		'selector-not-notation': null,
		// iOS still needs the prefixed text-size-adjust; font smoothing is prefix-only.
		'property-no-vendor-prefix': [true, { ignoreProperties: ['/text-size-adjust$/', '/font-smoothing$/'] }],
	},
};
