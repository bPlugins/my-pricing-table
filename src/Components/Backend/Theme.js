import { __ } from '@wordpress/i18n';
import { getEffectiveScheme } from './Settings/General';
import { safeHref } from '../../utils/safeHref';

const Theme = ({ attributes }) => {
	const { theme = 'demo-1', tables = [], columns } = attributes;

	const cols = typeof columns === 'object' && columns !== null
		? { desktop: 3, tablet: 2, mobile: 1, ...columns }
		: { desktop: typeof columns === 'number' ? columns : 3, tablet: 2, mobile: 1 };
	const colClasses = `columns-${cols.desktop || 3} columns-tablet-${cols.tablet || 2} columns-mobile-${cols.mobile || 1}`;

	if (!tables || !tables.length) {
		return null;
	}

	const renderFeatures = (features = []) => (
		<ul>
			{features.map((feat, idx) => (
				<li key={idx} className={feat.enabled === false ? 'disable' : ''}>
					{feat.text}
				</li>
			))}
		</ul>
	);

	switch (theme) {
		case 'demo-1':
			return (
				<div className="bppt_pricing">
					{tables.map((tbl, i) => {
						const scheme = getEffectiveScheme('demo-1', tbl.colorScheme, i);
						const schemeClass = scheme && scheme !== 'default' ? scheme : '';
						return (
							<div key={i} className={`plan ${schemeClass} bppt-plan-${i}`.trim()}>
								<div className="plan-inner">
									{tbl.isFeatured && <div className="hot">{tbl.badge || __('Hot', 'my-pricing-table')}</div>}
									<div className="plan-entry-title">
										<h3>{tbl.name}</h3>
										<div className="price">
											{tbl.currency}{tbl.price}
											<span>/{tbl.unit}</span>
										</div>
									</div>
									{tbl.features && tbl.features.length > 0 && (
										<div className="plan-entry-content">
											{renderFeatures(tbl.features)}
										</div>
									)}
									<div className="bttn">
										<a
											href={safeHref(tbl.btnLink)}
											target={tbl.btnNewTab ? '_blank' : undefined}
											rel={tbl.btnNewTab ? 'noopener noreferrer' : undefined}
										>
											{tbl.btnText || __('Choose Plan', 'my-pricing-table')}
										</a>
									</div>
								</div>
							</div>
						);
					})}
				</div>
			);

		case 'demo-2':
			return (
				<div className="bppt_container">
					{tables.map((tbl, i) => {
						const scheme = getEffectiveScheme('demo-2', tbl.colorScheme, i);
						const schemeClass = scheme && scheme !== 'default' ? scheme : '';
						return (
							<div key={i} className={`pricingTableTwo ${schemeClass} bppt-plan-${i}`.trim()}>
								{tbl.isFeatured && <div className="hot">{tbl.badge || __('Hot', 'my-pricing-table')}</div>}
								<div>
									<div className="pricingTable-header">
										<h3 className="title">{tbl.name}</h3>
									</div>
									<div className="price-value">
										{tbl.currency}{tbl.price}
										<span>/{tbl.unit}</span>
									</div>
									{tbl.features && tbl.features.length > 0 && (
										<div className="pricing-content">
											{renderFeatures(tbl.features)}
										</div>
									)}
									<div className="pricingTable-signup">
										<a
											href={safeHref(tbl.btnLink)}
											target={tbl.btnNewTab ? '_blank' : undefined}
											rel={tbl.btnNewTab ? 'noopener noreferrer' : undefined}
										>
											{tbl.btnText || __('Choose Plan', 'my-pricing-table')}
										</a>
									</div>
								</div>
							</div>
						);
					})}
				</div>
			);

		case 'demo-3':
			return (
				<div className="bppt_table3">
					{tables.map((tbl, i) => {
						const scheme = getEffectiveScheme('demo-3', tbl.colorScheme, i);
						const schemeClass = scheme && scheme !== 'default' ? scheme : '';
						return (
							<div key={i} className={`pricingTable ${schemeClass} bppt-plan-${i}`.trim()}>
								{tbl.isFeatured && <div className="hot">{tbl.badge || __('Hot', 'my-pricing-table')}</div>}
								<div className="pricingTable-header">
									<h3 className="title">{tbl.name}</h3>
								</div>
								<div className="price-value">
									<span className="amount">
										{tbl.currency}{tbl.price}
									</span>
									<span className="duration">/{tbl.unit}</span>
								</div>
								{tbl.features && tbl.features.length > 0 && (
									<div className="pricing-content">
										{renderFeatures(tbl.features)}
									</div>
								)}
								<div className="pricingTable-signup-three">
									<a
										href={safeHref(tbl.btnLink)}
										target={tbl.btnNewTab ? '_blank' : undefined}
										rel={tbl.btnNewTab ? 'noopener noreferrer' : undefined}
									>
										{tbl.btnText || __('Choose Plan', 'my-pricing-table')}
									</a>
								</div>
							</div>
						);
					})}
				</div>
			);

		case 'demo-4':
			return (
				<div className={`priceTableBGBefore ${colClasses}`}>
					{tables.map((tbl, i) => {
						const scheme = getEffectiveScheme('demo-4', tbl.colorScheme, i);
						const schemeClass = scheme && scheme !== 'default' ? scheme : '';
						return (
							<div key={i} className={`pricingTableFour ${schemeClass} bppt-plan-${i}`.trim()}>
								<div className="pricingContent">
									{tbl.isFeatured && <div className="hot">{tbl.badge || __('Hot', 'my-pricing-table')}</div>}
									<div>
										<div className="pricingHeader">
											<h3 className="title">{tbl.name}</h3>
										</div>
										{tbl.features && tbl.features.length > 0 && (
											<ul className="pricingFeatures">
												{tbl.features.map((feat, fIdx) => (
													<li key={fIdx} className={feat.enabled === false ? 'disable' : ''}>
														{feat.text}
													</li>
												))}
											</ul>
										)}
									</div>
									<div>
										<div className="pricingValue">
											<span className="amount">
												{tbl.currency}{tbl.price}
											</span>
											<span className="duration">{tbl.unit}</span>
										</div>
										<div className="pricingSignUp">
											<a
												href={safeHref(tbl.btnLink)}
												target={tbl.btnNewTab ? '_blank' : undefined}
												rel={tbl.btnNewTab ? 'noopener noreferrer' : undefined}
											>
												{tbl.btnText || __('Choose Plan', 'my-pricing-table')}
											</a>
										</div>
									</div>
								</div>
							</div>
						);
					})}
				</div>
			);

		case 'demo-5':
		default:
			return (
				<div className={`priceTableGradient ${colClasses}`}>
					{tables.map((tbl, i) => {
						const scheme = getEffectiveScheme('demo-5', tbl.colorScheme, i);
						const schemeClass = scheme && scheme !== 'default' ? scheme : '';
						return (
							<div key={i} className={`pricingTable ${schemeClass} bppt-plan-${i}`.trim()}>
								{tbl.isFeatured && <div className="hot">{tbl.badge || __('Hot', 'my-pricing-table')}</div>}
								<div>
									<div className="pricingHeader">
										<h3 className="title">{tbl.name}</h3>
									</div>
									<div className="pricingValue">
										<span className="amount">
											{tbl.currency}{tbl.price}
										</span>
										<span className="duration">/{tbl.unit}</span>
									</div>
									{tbl.features && tbl.features.length > 0 && (
										<ul className="pricingFeatures">
											{tbl.features.map((feat, fIdx) => (
												<li key={fIdx} className={feat.enabled === false ? 'disable' : ''}>
													{feat.text}
												</li>
											))}
										</ul>
									)}
								</div>
								<div className="pricingSignUp">
									<a
										href={safeHref(tbl.btnLink)}
										target={tbl.btnNewTab ? '_blank' : undefined}
										rel={tbl.btnNewTab ? 'noopener noreferrer' : undefined}
									>
										{tbl.btnText || __('Choose Plan', 'my-pricing-table')}
									</a>
								</div>
							</div>
						);
					})}
				</div>
			);
	}
};

export default Theme;
