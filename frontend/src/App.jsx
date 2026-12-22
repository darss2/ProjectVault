import React from 'react';
import AuthGate from './pages/auth/Auth.jsx';
import AdminDashboard from './pages/admin/AdminDashboard.jsx';

// Preserve the original cascade across shared controls, pages and themes.
import './styles/dashboard/requests.css';
import './styles/shared/style.css';
import './styles/auth/auth.css';
import './styles/dashboard/customer.css';
import './styles/dashboard/customer-theme.css';
import './styles/auth/login-design.css';
import './styles/auth/logout.css';
import './styles/dashboard/admin.css';
import './styles/shared/responsive.css';
import './styles/dashboard/dashboard.css';
import './styles/dashboard/workspace.css';
import './styles/shared/layout.css';
import './styles/shared/theme.css';

export default function App(){
 return <AuthGate><AdminDashboard/></AuthGate>;
}
