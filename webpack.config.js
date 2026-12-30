const path = require("path");
const webpack = require("webpack");
const defaultConfig = require("@wordpress/scripts/config/webpack.config");
const ESLintPlugin = require("eslint-webpack-plugin");
const AssetPhpGuardPlugin = require("./tools/asset-php-guard-plugin");
const StyleOnlyEntryPlugin = require("./tools/style-only-entry-plugin");

const tool = (file) => path.resolve(__dirname, "tools", file);

const plugins = defaultConfig.plugins.filter((p) => {
  if (
    Object.values(p).length === 2 &&
    Object.values(p)?.[1]["filename"] &&
    Object.values(p)?.[1]["filename"] === "[name]-rtl.css"
  ) {
    return false;
  }
  return true;
});

module.exports = {
  ...defaultConfig,
  entry: {
    ...defaultConfig.entry(),
    view: './src/style.scss',
    'admin/dashboard': './src/admin/dashboard.js',
    'admin-post': './src/admin/post.js'
  },
  resolve: {
    ...defaultConfig.resolve,
    // bpl-tools (../bpl-tools) is source only: its packages come from this plugin's node_modules, so a clean
    // checkout builds after `npm ci` here.
    modules: [path.resolve(__dirname, "node_modules"), "node_modules"],
  },
  module: {
    ...defaultConfig.module,
    rules: [
      ...defaultConfig.module.rules.map((rule) => {
        if (String(rule.test) !== String(/\.(sc|sa)ss$/) || !Array.isArray(rule.use)) {
          return rule;
        }
        // The dashboard fonts are bundled (src/admin/fonts.scss): drops a Google Fonts @import of bpl-tools.
        const use = [...rule.use];
        use.splice(use.length - 1, 0, tool("strip-google-fonts-loader.js"), tool("drop-pro-artwork-loader.js"));
        return { ...rule, use };
      }),
      // Adds the text domain 'my-pricing-table' to the bpl-tools strings, which have none.
      {
        test: /\.js$/,
        include: path.resolve(__dirname, "../bpl-tools"),
        exclude: /node_modules/,
        enforce: "pre",
        use: [tool("add-text-domain-loader.js")],
      },
      {
        test: /bpl-tools[\\/](Admin[\\/])?utils[\\/]icons\.js$/,
        enforce: "pre",
        use: [tool("drop-pro-artwork-loader.js")],
      },
    ],
  },
  plugins: [
    ...plugins,
    new ESLintPlugin({ failOnError: false }),
    new AssetPhpGuardPlugin(),
    new StyleOnlyEntryPlugin(),
    // Never rendered here; see tools/empty-component.js.
    new webpack.NormalModuleReplacementPlugin(
      /bpl-tools[\\/]Components[\\/](CustomCodeEditor|IconLibrary|SelectPureControl)[\\/]\1(\.js)?$/,
      tool("empty-component.js")
    ),
  ],
  optimization: {},
};
