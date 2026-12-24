/**
 * Stand-in for bpl-tools components this plugin never renders (see webpack.config.js). The shared Components
 * index exports them, which would bundle the Ace editor and the icon sets into build/index.js.
 */
const EmptyComponent = () => null;

export default EmptyComponent;
