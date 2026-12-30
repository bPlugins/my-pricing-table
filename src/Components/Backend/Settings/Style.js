import { __ } from '@wordpress/i18n';
import {
	PanelBody,
	PanelRow,
	SelectControl,
	__experimentalUnitControl as UnitControl
} from '@wordpress/components';
import {
	Background,
	BoxControl,
	ColorControl,
	ColorsControl,
	Typography,
	ShadowControl
} from '../../../../../bpl-tools/Components';
import { pxUnit } from '../../../../../bpl-tools/utils/options';
import { THEME_OPTIONS } from './General';
import { DEFAULT_THEME_STYLES, getMergedThemeStyle } from '../../../utils/themeStyles';

const Style = ({ attributes, setAttributes }) => {
	const { theme = 'demo-1', styles = {} } = attributes;

	const currentThemeName = THEME_OPTIONS.find(o => o.value === theme)?.label || theme;
	const currentStyle = getMergedThemeStyle(theme, styles);
	const currentDefault = DEFAULT_THEME_STYLES[theme] || DEFAULT_THEME_STYLES['demo-1'];

	const updateStyle = (key, value) => {
		const themeStyles = styles?.[theme] || {};
		const nextStyles = {
			...styles,
			[theme]: {
				...themeStyles,
				[key]: value
			}
		};
		setAttributes({ styles: nextStyles });
	};

	const updateStyles = updates => {
		const themeStyles = styles?.[theme] || {};
		const nextStyles = {
			...styles,
			[theme]: {
				...themeStyles,
				...updates
			}
		};
		setAttributes({ styles: nextStyles });
	};

	return (
		<>
			<div style={{ margin: '10px 16px', padding: '10px', background: '#f0f6fc', border: '1px solid #c8d7e1', borderRadius: '4px', fontSize: '12px' }}>
				<strong>{__('Current Theme Styling:', 'my-pricing-table')}</strong>{' '}
				<span style={{ color: '#007cba' }}>{currentThemeName}</span>
			</div>

			{/* Container */}
			<PanelBody className="bPlPanelBody" title={__('Container', 'my-pricing-table')} initialOpen={true}>
				<Background
					label={__('Container Background:', 'my-pricing-table')}
					isImage={false}
					value={currentStyle.wrapBg}
					onChange={val => updateStyle('wrapBg', val)}
					defaults={currentDefault.wrapBg}
				/>

				<div style={{ marginTop: '16px' }}>
					<BoxControl
						label={__('Container Padding:', 'my-pricing-table')}
						values={currentStyle.wrapPadding}
						onChange={val => updateStyle('wrapPadding', val)}
						resetValues={currentDefault.wrapPadding}
					/>
				</div>

				<div style={{ marginTop: '16px' }}>
					<BoxControl
						label={__('Container Margin:', 'my-pricing-table')}
						values={currentStyle.wrapMargin}
						onChange={val => updateStyle('wrapMargin', val)}
						resetValues={currentDefault.wrapMargin}
					/>
				</div>

				<PanelRow style={{ marginTop: '16px' }}>
					<UnitControl
						label={__('Border Radius:', 'my-pricing-table')}
						labelPosition="left"
						value={currentStyle.wrapRadius}
						onChange={val => updateStyle('wrapRadius', val)}
					/>
				</PanelRow>
			</PanelBody>

			{/* Card */}
			<PanelBody className="bPlPanelBody" title={__('Card', 'my-pricing-table')} initialOpen={false}>
				<Background
					label={__('Card Background:', 'my-pricing-table')}
					isImage={false}
					value={currentStyle.cardBg}
					onChange={val => updateStyle('cardBg', val)}
					defaults={currentDefault.cardBg}
				/>

				<div style={{ marginTop: '16px' }}>
					<BoxControl
						label={__('Card Padding:', 'my-pricing-table')}
						values={currentStyle.cardPadding}
						onChange={val => updateStyle('cardPadding', val)}
						resetValues={currentDefault.cardPadding}
					/>
				</div>

				<div style={{ marginTop: '16px' }}>
					<BoxControl
						label={__('Card Margin:', 'my-pricing-table')}
						values={currentStyle.cardMargin}
						onChange={val => updateStyle('cardMargin', val)}
						resetValues={currentDefault.cardMargin}
					/>
				</div>

				<div style={{ marginTop: '16px' }}>
					<SelectControl
						label={__('Border Style:', 'my-pricing-table')}
						value={currentStyle.cardBorderStyle || 'none'}
						options={[
							{ label: __('None', 'my-pricing-table'), value: 'none' },
							{ label: __('Solid', 'my-pricing-table'), value: 'solid' },
							{ label: __('Dashed', 'my-pricing-table'), value: 'dashed' },
							{ label: __('Dotted', 'my-pricing-table'), value: 'dotted' },
							{ label: __('Double', 'my-pricing-table'), value: 'double' }
						]}
						onChange={val => updateStyle('cardBorderStyle', val)}
					/>
				</div>

				{currentStyle.cardBorderStyle && currentStyle.cardBorderStyle !== 'none' && (
					<>
						<PanelRow style={{ marginTop: '12px' }}>
							<UnitControl
								label={__('Border Width:', 'my-pricing-table')}
								labelPosition="left"
								value={currentStyle.cardBorderWidth || '1px'}
								onChange={val => updateStyle('cardBorderWidth', val)}
								units={[pxUnit()]}
							/>
						</PanelRow>
						<div style={{ marginTop: '12px' }}>
							<ColorControl
								label={__('Border Color:', 'my-pricing-table')}
								value={currentStyle.cardBorderColor || '#e0e0e0'}
								onChange={val => updateStyle('cardBorderColor', val)}
								defaultColor={currentDefault.cardBorderColor || '#e0e0e0'}
							/>
						</div>
					</>
				)}

				<PanelRow style={{ marginTop: '16px' }}>
					<UnitControl
						label={__('Border Radius:', 'my-pricing-table')}
						labelPosition="left"
						value={currentStyle.cardRadius}
						onChange={val => updateStyle('cardRadius', val)}
					/>
				</PanelRow>

				<div style={{ marginTop: '16px' }}>
					<ShadowControl
						label={__('Card Shadow:', 'my-pricing-table')}
						value={currentStyle.cardShadow}
						onChange={val => updateStyle('cardShadow', val)}
						defaults={currentDefault.cardShadow}
					/>
				</div>
			</PanelBody>

			{/* Header & Title */}
			<PanelBody className="bPlPanelBody" title={__('Header & Title', 'my-pricing-table')} initialOpen={false}>
				<ColorControl
					label={__('Title Color:', 'my-pricing-table')}
					value={currentStyle.titleColor}
					onChange={val => updateStyle('titleColor', val)}
					defaultColor={currentDefault.titleColor}
				/>

				<div style={{ marginTop: '14px' }}>
					<SelectControl
						label={__('Title Alignment:', 'my-pricing-table')}
						value={currentStyle.titleAlign || 'default'}
						options={[
							{ label: __('Default', 'my-pricing-table'), value: 'default' },
							{ label: __('Left', 'my-pricing-table'), value: 'left' },
							{ label: __('Center', 'my-pricing-table'), value: 'center' },
							{ label: __('Right', 'my-pricing-table'), value: 'right' }
						]}
						onChange={val => updateStyle('titleAlign', val)}
					/>
				</div>

				<div style={{ marginTop: '14px' }}>
					<Typography
						label={__('Title Typography:', 'my-pricing-table')}
						value={currentStyle.titleTypo}
						onChange={val => updateStyle('titleTypo', val)}
						defaults={currentDefault.titleTypo}
					/>
				</div>
			</PanelBody>

			{/* Price & Billing Period */}
			<PanelBody className="bPlPanelBody" title={__('Price & Period', 'my-pricing-table')} initialOpen={false}>
				<ColorControl
					label={__('Price Color:', 'my-pricing-table')}
					value={currentStyle.priceColor}
					onChange={val => updateStyle('priceColor', val)}
					defaultColor={currentDefault.priceColor}
				/>

				{(theme === 'demo-1' || theme === 'demo-3') && (
					<div style={{ marginTop: '14px' }}>
						<ColorControl
							label={__('Price Badge / Bar Background:', 'my-pricing-table')}
							value={currentStyle.priceBg}
							onChange={val => updateStyle('priceBg', val)}
							defaultColor={currentDefault.priceBg}
						/>
					</div>
				)}

				<div style={{ marginTop: '14px' }}>
					<Typography
						label={__('Price Typography:', 'my-pricing-table')}
						value={currentStyle.priceTypo}
						onChange={val => updateStyle('priceTypo', val)}
						defaults={currentDefault.priceTypo}
					/>
				</div>

				<div style={{ marginTop: '14px' }}>
					<ColorControl
						label={__('Period / Unit Color:', 'my-pricing-table')}
						value={currentStyle.unitColor}
						onChange={val => updateStyle('unitColor', val)}
						defaultColor={currentDefault.unitColor}
					/>
				</div>

				<div style={{ marginTop: '14px' }}>
					<Typography
						label={__('Period / Unit Typography:', 'my-pricing-table')}
						value={currentStyle.unitTypo}
						onChange={val => updateStyle('unitTypo', val)}
						defaults={currentDefault.unitTypo}
					/>
				</div>
			</PanelBody>

			{/* Features List */}
			<PanelBody className="bPlPanelBody" title={__('Features List', 'my-pricing-table')} initialOpen={false}>
				<ColorControl
					label={__('Feature Text Color:', 'my-pricing-table')}
					value={currentStyle.featureColor}
					onChange={val => updateStyle('featureColor', val)}
					defaultColor={currentDefault.featureColor}
				/>

				<div style={{ marginTop: '14px' }}>
					<ColorControl
						label={__('Disabled Feature Color:', 'my-pricing-table')}
						value={currentStyle.featureDisabledColor}
						onChange={val => updateStyle('featureDisabledColor', val)}
						defaultColor={currentDefault.featureDisabledColor || '#aaaaaa'}
					/>
				</div>

				<div style={{ marginTop: '14px' }}>
					<Typography
						label={__('Feature Typography:', 'my-pricing-table')}
						value={currentStyle.featureTypo}
						onChange={val => updateStyle('featureTypo', val)}
						defaults={currentDefault.featureTypo}
					/>
				</div>
			</PanelBody>

			{/* Featured Badge */}
			<PanelBody className="bPlPanelBody" title={__('Featured Badge', 'my-pricing-table')} initialOpen={false}>
				<ColorsControl
					label={__('Badge Colors:', 'my-pricing-table')}
					value={currentStyle.badgeColors}
					onChange={val => {
						const bgVal = val?.bgType === 'gradient' && val?.gradient ? val.gradient : val?.bg;
						updateStyles({
							badgeColors: val,
							badgeColor: val?.color || '',
							badgeBg: bgVal || ''
						});
					}}
					defaults={currentDefault.badgeColors}
				/>

				<div style={{ marginTop: '14px' }}>
					<ColorsControl
						label={__('Hover Colors:', 'my-pricing-table')}
						value={currentStyle.badgeHoverColors}
						onChange={val => {
							const bgVal = val?.bgType === 'gradient' && val?.gradient ? val.gradient : val?.bg;
							updateStyles({
								badgeHoverColors: val,
								badgeHoverColor: val?.color || '',
								badgeHoverBg: bgVal || ''
							});
						}}
						defaults={currentDefault.badgeHoverColors}
					/>
				</div>

				<PanelRow style={{ marginTop: '16px' }}>
					<UnitControl
						label={__('Badge Border Radius:', 'my-pricing-table')}
						labelPosition="left"
						value={currentStyle.badgeRadius || '3px'}
						onChange={val => updateStyle('badgeRadius', val)}
						units={[pxUnit()]}
					/>
				</PanelRow>
			</PanelBody>

			{/* Button */}
			<PanelBody className="bPlPanelBody" title={__('Button', 'my-pricing-table')} initialOpen={false}>
				<ColorsControl
					label={__('Button Colors:', 'my-pricing-table')}
					value={currentStyle.btnColors}
					onChange={val => updateStyle('btnColors', val)}
					defaults={currentDefault.btnColors}
				/>

				<div style={{ marginTop: '14px' }}>
					<ColorsControl
						label={__('Hover Colors:', 'my-pricing-table')}
						value={currentStyle.btnHoverColors}
						onChange={val => updateStyle('btnHoverColors', val)}
						defaults={currentDefault.btnHoverColors}
					/>
				</div>

				<div style={{ marginTop: '14px' }}>
					<Typography
						label={__('Button Typography:', 'my-pricing-table')}
						value={currentStyle.btnTypo}
						onChange={val => updateStyle('btnTypo', val)}
						defaults={currentDefault.btnTypo}
					/>
				</div>

				<div style={{ marginTop: '16px' }}>
					<BoxControl
						label={__('Button Padding:', 'my-pricing-table')}
						values={currentStyle.btnPadding}
						onChange={val => updateStyle('btnPadding', val)}
						resetValues={currentDefault.btnPadding}
					/>
				</div>

				<div style={{ marginTop: '16px' }}>
					<SelectControl
						label={__('Button Border Style:', 'my-pricing-table')}
						value={currentStyle.btnBorderStyle || 'none'}
						options={[
							{ label: __('None', 'my-pricing-table'), value: 'none' },
							{ label: __('Solid', 'my-pricing-table'), value: 'solid' },
							{ label: __('Dashed', 'my-pricing-table'), value: 'dashed' },
							{ label: __('Dotted', 'my-pricing-table'), value: 'dotted' },
							{ label: __('Double', 'my-pricing-table'), value: 'double' }
						]}
						onChange={val => updateStyle('btnBorderStyle', val)}
					/>
				</div>

				{currentStyle.btnBorderStyle && currentStyle.btnBorderStyle !== 'none' && (
					<>
						<PanelRow style={{ marginTop: '12px' }}>
							<UnitControl
								label={__('Button Border Width:', 'my-pricing-table')}
								labelPosition="left"
								value={currentStyle.btnBorderWidth || '1px'}
								onChange={val => updateStyle('btnBorderWidth', val)}
								units={[pxUnit()]}
							/>
						</PanelRow>
						<div style={{ marginTop: '12px' }}>
							<ColorControl
								label={__('Button Border Color:', 'my-pricing-table')}
								value={currentStyle.btnBorderColor || '#323232'}
								onChange={val => updateStyle('btnBorderColor', val)}
								defaultColor={currentDefault.btnBorderColor || '#323232'}
							/>
						</div>
					</>
				)}

				<PanelRow style={{ marginTop: '16px' }}>
					<UnitControl
						label={__('Button Border Radius:', 'my-pricing-table')}
						labelPosition="left"
						value={currentStyle.btnRadius}
						onChange={val => updateStyle('btnRadius', val)}
					/>
				</PanelRow>

				<div style={{ marginTop: '16px' }}>
					<ShadowControl
						label={__('Button Shadow:', 'my-pricing-table')}
						value={currentStyle.btnShadow}
						onChange={val => updateStyle('btnShadow', val)}
						defaults={currentDefault.btnShadow || []}
					/>
				</div>
			</PanelBody>
		</>
	);
};

export default Style;
