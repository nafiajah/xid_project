
import React from 'react';
import { createRoot } from 'react-dom/client';

function App() {
    return React.createElement(
        'div',
        null,
        React.createElement('h1', null, 'Hello, React!'),
        React.createElement('p', null, 'Welcome to your new React app.'),
        React.createElement(
            'button',
            {
                onClick: () => alert('Button clicked!')
            },
            'Click Me'
        )
    );
}

const root = createRoot(document.getElementById('app'));
root.render(React.createElement(App));
