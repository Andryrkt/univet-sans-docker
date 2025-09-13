import React, { useState } from 'react';

const HelloReact: React.FC = (): JSX.Element => {
    const [count, setCount] = useState<number>(0);

    return (
        <div className="hello-react bg-blue-100 p-6 rounded-lg shadow-lg max-w-md mx-auto">
            <h2 className="text-2xl font-bold text-blue-800 mb-4">Composant React avec Vite + Tailwind !</h2>
            <p className="text-lg text-gray-700 mb-4">Compteur: <span className="font-semibold text-blue-600">{count}</span></p>
            <button
                onClick={() => setCount(count + 1)}
                className="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors duration-200"
            >
                Incrémenter
            </button>
        </div>
    );
};

export default HelloReact;
