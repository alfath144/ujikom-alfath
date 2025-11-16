import React from 'react';
import { createRoot } from 'react-dom/client';
import AuthPortal from './auth-portal.jsx';

const container = document.getElementById('auth-portal-root');
if (container) {
    const root = createRoot(container);
    root.render(<AuthPortal />);
}
