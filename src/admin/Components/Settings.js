import { useEffect, useState } from 'react';
import { __ } from '@wordpress/i18n';

import useWPAjax from '../../../../bpl-tools/hooks/useWPAjax';
import { checkCircleIcon, closeIcon, warningIcon } from '../../../../bpl-tools/Admin/utils/icons';
import '../../../../bpl-tools/Admin/Settings/style.scss';

/**
 * State of the "Load Google Fonts" switch. Used in App, which stays mounted: the Settings page is removed
 * when another tab opens, and would start again from the value of the page load.
 */
export const useGoogleFonts = ({ googleFonts = false, googleFontsNonce = '' }) => {
	const [enabled, setEnabled] = useState(true === googleFonts);
	const [notice, setNotice] = useState('');

	const { data, saveData, isLoading, error } = useWPAjax('bppt_save_google_fonts', { nonce: googleFontsNonce }, false) || {};

	useEffect(() => {
		if (data) {
			setEnabled(true === data.enabled);
			setNotice(data.message || '');
			const timer = setTimeout(() => setNotice(''), 4000);
			return () => clearTimeout(timer);
		}
	}, [data]);

	useEffect(() => {
		if (error) {
			setNotice(__('The setting could not be saved.', 'my-pricing-table'));
		}
	}, [error]);

	const toggle = () => {
		if (!isLoading && saveData) {
			setNotice('');
			saveData({ enabled: String(!enabled) });
		}
	};

	return { enabled, isLoading, failed: !!error, notice, setNotice, toggle };
};

/**
 * Settings page: "Load Google Fonts". Saved by includes/class-bppt-settings.php.
 */
const Settings = ({ version, fontsSetting }) => {
	const { enabled, isLoading, failed, notice, setNotice, toggle } = fontsSetting;

	return <div className='bPlDashboardSettings'>
		<header className='settingsHero'>
			<span className='settingsEyebrow'>{__('Settings', 'my-pricing-table')}</span>
			<h1>{__('Manage plugin preferences', 'my-pricing-table')}</h1>
		</header>

		<section className='settingsCard'>
			<header className='settingsCardHead'>
				<div>
					<h2>{__('Load Google Fonts', 'my-pricing-table')}</h2>
					<p>{__('Lato, Poppins, Roboto and Rubik are included in the plugin, and your pages use these copies. When this is on, the block editor loads the fonts of your Pricing Table blocks, also these four, from Google (fonts.googleapis.com and fonts.gstatic.com), so you can preview them. Your browser then sends its IP address and the font names to Google. Pages your visitors see never load fonts from Google through this plugin.', 'my-pricing-table')}</p>
				</div>
			</header>

			<footer className='settingsCardFoot'>
				<div className='toggleRow'>
					<label className='settingsToggle'>
						<input type='checkbox' checked={enabled} onChange={toggle} disabled={isLoading} aria-label={__('Load Google Fonts', 'my-pricing-table')} />
						<span className='toggleSlider' />
					</label>

					<div className='toggleLabel'>
						<strong>{enabled ? __('Google Fonts are ON', 'my-pricing-table') : __('Google Fonts are OFF', 'my-pricing-table')}</strong>
						<span>{enabled ? __('The editor loads chosen fonts from Google', 'my-pricing-table') : __('Nothing is loaded from Google', 'my-pricing-table')}</span>
					</div>
				</div>

				{isLoading && <span className='settingsSaving'>{__('Saving…', 'my-pricing-table')}</span>}
				{version && <span className='settingsVer'>v{version}</span>}
			</footer>
		</section>

		{notice && <div className={`settingsToast ${failed ? 'warning' : 'success'}`} role='status'>
			{failed ? warningIcon : checkCircleIcon}
			<span>{notice}</span>
			<button onClick={() => setNotice('')} aria-label={__('Dismiss', 'my-pricing-table')}>{closeIcon}</button>
		</div>}
	</div>;
};

export default Settings;
