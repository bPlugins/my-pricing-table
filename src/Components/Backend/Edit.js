import { useBlockProps } from '@wordpress/block-editor';
import ServerSideRender from '@wordpress/server-side-render';

import Settings from './Settings/Settings';
import Style from '../Common/Style';
import Theme from './Theme';
import { cleanAttributes } from '../../utils/cleanAttributes';

const Edit = props => {
	const { setAttributes, clientId } = props;
	const attributes = cleanAttributes(props.attributes);
	const { tableId, theme = 'demo-1' } = attributes;
	const blockProps = useBlockProps({
		className: `bppt-pricing-table-editor-wrapper bppt-theme-${theme} bppt-${clientId}`
	});

	return (
		<div {...blockProps}>
			<Style attributes={attributes} clientId={clientId} />
			<Settings attributes={attributes} setAttributes={setAttributes} />

			{tableId ? (
				<ServerSideRender
					block="bppt/pricing-table"
					attributes={props.attributes}
				/>
			) : (
				<Theme attributes={attributes} />
			)}
		</div>
	);
};

export default Edit;
