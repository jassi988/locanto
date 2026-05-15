import './bootstrap';
import React from 'react';
import { createRoot } from 'react-dom/client';

function SearchPageSkeleton() {
    return (
        <div style={{ maxWidth: 1180, margin: '0 auto', padding: '24px 16px 48px' }}>
            <div style={{ height: 180, borderRadius: 24, marginBottom: 18, background: 'linear-gradient(90deg, #f4f4f4 25%, #ececec 37%, #f4f4f4 63%)', backgroundSize: '400% 100%', animation: 'DeepEscorts-shimmer 1.4s ease infinite' }} />
            <div style={{ background: '#fff', borderRadius: 20, padding: 18, boxShadow: '0 12px 28px rgba(17,17,17,.06)', marginBottom: 22 }}>
                <div style={{ height: 20, borderRadius: 10, width: '42%', marginBottom: 16, background: 'linear-gradient(90deg, #f4f4f4 25%, #ececec 37%, #f4f4f4 63%)', backgroundSize: '400% 100%', animation: 'DeepEscorts-shimmer 1.4s ease infinite' }} />
                <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(180px, 1fr))', gap: 12 }}>
                    {Array.from({ length: 5 }).map((_, index) => (
                        <div key={index} style={{ height: 48, borderRadius: 12, background: 'linear-gradient(90deg, #f4f4f4 25%, #ececec 37%, #f4f4f4 63%)', backgroundSize: '400% 100%', animation: 'DeepEscorts-shimmer 1.4s ease infinite' }} />
                    ))}
                </div>
            </div>
        </div>
    );
}

if (typeof document !== 'undefined' && !document.getElementById('DeepEscorts-searchpage-shimmer')) {
    const style = document.createElement('style');
    style.id = 'DeepEscorts-searchpage-shimmer';
    style.innerHTML = '@keyframes DeepEscorts-shimmer { 0% { background-position: 100% 0; } 100% { background-position: -100% 0; } }';
    document.head.appendChild(style);
}


function mountReact(selector) {
    document.querySelectorAll(selector).forEach((node) => {
        const componentName = node.dataset.component;
        const componentProps = node.dataset.props ? JSON.parse(node.dataset.props) : {};
        const root = createRoot(node);

        root.render(<AppShell componentName={componentName} componentProps={componentProps} />);
    });
}

const pages = {
    SearchPage: React.lazy(() => import('./pages/SearchPage.jsx')),
    AdShowPage: React.lazy(() => import('./pages/AdShowPage.jsx')),
    PostAdPage: React.lazy(() => import('./pages/PostAdPage.jsx')),
    UserDashboardPage: React.lazy(() => import('./pages/UserDashboardPage.jsx')),
    AdminDashboardPage: React.lazy(() => import('./pages/AdminDashboardPage.jsx')),
    AdminPlansPage: React.lazy(() => import('./pages/AdminPlansPage.jsx')),
    AdminUsersPage: React.lazy(() => import('./pages/AdminUsersPage.jsx')),
    AdminModerationPage: React.lazy(() => import('./pages/AdminModerationPage.jsx')),
};

const fallbackByPage = {
    SearchPage: <SearchPageSkeleton />,
};

const AppShell = ({ componentName, componentProps = {} }) => {
    const LazyPage = pages[componentName];

    if (!LazyPage) {
        return null;
    }

    return (
        <React.Suspense fallback={fallbackByPage[componentName] ?? <div style={{ padding: 16 }}>Loading…</div>}>
            <LazyPage {...componentProps} />
        </React.Suspense>
    );
};

mountReact('[data-react-root]');
