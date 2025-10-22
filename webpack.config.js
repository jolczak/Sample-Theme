const defaultConfig = require('@wordpress/scripts/config/webpack.config');

const RemoveEmptyScriptsPlugin = require('webpack-remove-empty-scripts');

const path = require('path');

const config = {
	...defaultConfig,
	...{
		entry: {
			'js/frontend': path.resolve(
				process.cwd(),
				'src/js/frontend',
				'theme.js'
			),
			'css/frontend': path.resolve(
				process.cwd(),
				'src/css/frontend',
				'theme.css'
			)
		},
		plugins: [
			...defaultConfig.plugins,

			new RemoveEmptyScriptsPlugin({
				stage: RemoveEmptyScriptsPlugin.STAGE_AFTER_PROCESS_PLUGINS,
			}),
		],
		mode: 'development'
	}
}

module.exports = (env, argv) => {
	if(env.WEBPACK_BUILD) {
		config.mode = 'production'
	}

	return config;	
};
