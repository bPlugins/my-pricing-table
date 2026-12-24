import { HashRouter as Router, Routes, Route, Navigate } from 'react-router-dom';

import Demos from '../../../../bpl-tools/Admin/Demos';

import Layout from './Layout';
import Welcome from './Welcome';
import Settings, { useGoogleFonts } from './Settings';
import { demoInfo, welcomeInfo } from '../utils/data';

const App = (props) => {
	const {  adminUrl } = props;
	const fontsSetting = useGoogleFonts(props);

	return (
		<Router>
			<Routes>
				<Route path='/' element={<Layout {...props} />}>
					<Route index element={<Welcome {...props} {...welcomeInfo(adminUrl)} />} />
					<Route path='welcome' element={<Welcome {...props} {...welcomeInfo(adminUrl)} />} />
					<Route path='demos' element={<Demos {...props} demoInfo={demoInfo} />} />
					<Route path='settings' element={<Settings {...props} fontsSetting={fontsSetting} />} />
					<Route path='*' element={<Navigate to='/welcome' replace />} />
				</Route>
			</Routes>
		</Router>
	);
};

export default App;
