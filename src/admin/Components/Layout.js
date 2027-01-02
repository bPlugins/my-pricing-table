import { __ } from '@wordpress/i18n';
import { Outlet, Link, useLocation } from 'react-router-dom';
import Header from '../../../../bpl-tools/Admin/Header/Base';

const navigation = [
	{ name: __('Welcome', 'my-pricing-table'), href: '/welcome' },
	{ name: __('Demos', 'my-pricing-table'), href: '/demos' },
	{ name: __('Settings', 'my-pricing-table'), href: '/settings' },
];

const Layout = (props) => {
	const location = useLocation();

	return (
		<div className='bPlDashboard'>
			<Header {...props}>
				<nav className='bPlDashboardNav'>
					{navigation?.map((item, index) => (
							<Link
								key={index}
								to={item.href}
								className={`navLink ${location.pathname === item.href ? 'active' : ''}`}
							>
								{item.name}
							</Link>
						))}
				</nav>
			</Header>

			<main className='bPlDashboardMain'>
				<Outlet />
			</main>
		</div>
	);
};

export default Layout;
