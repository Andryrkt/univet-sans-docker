import React, { useState } from 'react';

const HelloReact: React.FC = (): JSX.Element => {
    const [count, setCount] = useState<number>(0);

    return (
        <div className="hello-react">
            <h2>Composant React avec Vite !</h2>
            <p>Compteur: {count}</p>
            <button
                onClick={() => setCount(count + 1)}
                className="btn btn-primary"
            >
                Incrémenter
            </button>
        </div>
    );
};

export default HelloReact;
