import React from 'react';
import { createRoot, Root } from 'react-dom/client';
import HelloReact from './components/HelloReact.tsx';

// Fonction pour initialiser React dans les éléments avec data-react
document.addEventListener('DOMContentLoaded', (): void => {
  const reactElements: NodeListOf<Element> = document.querySelectorAll('[data-react]');

  reactElements.forEach((element: Element): void => {
    const componentName: string | undefined = (element as HTMLElement).dataset.react;
    let Component: React.ComponentType | undefined;

    switch (componentName) {
      case 'HelloReact':
        Component = HelloReact;
        break;
      default:
        console.warn(`Composant React "${componentName}" non trouvé`);
        return;
    }

    if (Component) {
      const root: Root = createRoot(element as HTMLElement);
      root.render(React.createElement(Component));
    }
  });
});
