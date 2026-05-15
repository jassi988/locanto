import React from 'react';

export default function AdminDashboardPage({ componentProps = {} }) {
    return (
        <div style={{ maxWidth: 980, margin: '24px auto', padding: '0 16px' }}>
            <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', gap: 16, flexWrap: 'wrap' }}>
                <div>
                    <h1 style={{ fontSize: 24, fontWeight: 800, margin: 0 }}>Admin Dashboard</h1>
                    <p style={{ color: '#666', marginTop: 8 }}>Monitor the marketplace and create a new ad when needed.</p>
                </div>
                <a
                    href="/ads/create"
                    style={{
                        display: 'inline-flex',
                        alignItems: 'center',
                        justifyContent: 'center',
                        padding: '12px 20px',
                        borderRadius: 12,
                        background: '#f05a00',
                        color: '#fff',
                        textDecoration: 'none',
                        fontWeight: 800,
                    }}
                >
                    Post Ad
                </a>
            </div>
            <pre style={{ marginTop: 16, background: '#f7f7f7', padding: 12, borderRadius: 8 }}>
                {JSON.stringify(componentProps, null, 2)}
            </pre>
        </div>
    );
}
