import { __ } from '@wordpress/i18n';

import '../../../../bpl-tools/Admin/Welcome/style.scss';
import Overview from '../../../../bpl-tools/Admin/Welcome/Overview/Base';
import GettingStarted from '../../../../bpl-tools/Admin/Welcome/GettingStarted';
import Changelog from '../../../../bpl-tools/Admin/Welcome/Changelog';
import Info from '../../../../bpl-tools/Admin/Welcome/Info';

/**
 * Welcome page: the parts of bpl-tools Admin/Welcome/Free. That page links to a Pricing tab, which this
 * dashboard does not have, so the parts are used directly.
 */
const Welcome = (props) => {
	const { gettingStarted, pages, changelogsLimit, changelogsReadMoreLabel } = props;

	return <div className='bPlDashboardWelcome'>
		<div className='heroRow'>
			<Overview {...props} planBadge={<span className='planBadge isFree'>{__('Free Plan', 'my-pricing-table')}</span>} />

			<GettingStarted {...gettingStarted} pages={pages} />
		</div>

		<div className='contentRow'>
			<Changelog {...props} limit={changelogsLimit} loadMoreLabel={changelogsReadMoreLabel} />

			<Info {...props} />
		</div>
	</div>;
};

export default Welcome;
