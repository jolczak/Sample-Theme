module.exports = (ctx) => {
	const config = {
		plugins: {
			'postcss-import': {} ,
			'postcss-nested': {} , // SCSS style nesting
			'postcss-preset-env': {
				stage: 2,
				preserve: true, // Omit pre-polyfilled CSS.
				features: {
					'custom-media-queries': true, // Enable custom media query
					'nesting-rules': false, // CSS Spec nesting
				}
			},
			'cssnano': {}
		},
	};

	if ('development' === ctx.env) {
		config.map = true;
	} else {
		config.map = false;
	}

	return config;
};
