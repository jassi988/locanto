import React from 'react';

export default function AdminModerationPage({ componentProps = {} }) {
    return (
        <div style={{ maxWidth: 980, margin: '24px auto', padding: '0 16px' }}>
            <h1 style={{ fontSize: 24, fontWeight: 800 }}>Admin Moderation</h1>
            <p style={{ color: '#666', marginTop: 8 }}>React moderation queue shell ready.</p>
            <pre style={{ marginTop: 16, background: '#f7f7f7', padding: 12, borderRadius: 8 }}>
                {JSON.stringify(componentProps, null, 2)}
            </pre>
        </div>
    );
}
