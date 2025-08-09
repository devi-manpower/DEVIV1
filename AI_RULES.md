# AI Development Rules for DEVI Career Solutions

## 🛠️ Tech Stack Overview

- **Frontend**: React with TypeScript, Tailwind CSS for styling
- **Backend**: Node.js/Express server with REST API endpoints
- **Database**: MySQL (via XAMPP for local development)
- **Styling**: Tailwind CSS utility-first framework with custom components
- **Icons**: Lucide React for all icon needs
- **Forms**: Native HTML forms with custom validation
- **State Management**: React context/hooks for simple state, no Redux
- **Routing**: React Router for client-side navigation
- **Build Tool**: Vite for fast development builds
- **Deployment**: Traditional web hosting (Netlify/Vercel options available)

## 📚 Library Usage Rules

### 1. UI Components
- **Always** use shadcn/ui components when available
- For custom components, build with Tailwind CSS only
- No Material UI, Chakra UI, or other component libraries

### 2. Styling
- **Only** Tailwind CSS for styling (no SASS/LESS/CSS-in-JS)
- Custom CSS only for complex animations or unique cases
- Follow the existing design system colors and spacing

### 3. State Management
- Use React context/hooks for global state
- No Redux, Zustand, or other state libraries without approval
- Keep state as local as possible to components

### 4. Forms
- Native HTML forms with custom validation
- Formik/react-hook-form only for complex forms if absolutely needed
- Server-side validation is mandatory for all forms

### 5. API Calls
- Native fetch API for all HTTP requests
- No Axios or other HTTP clients without approval
- All API calls must handle errors gracefully

### 6. Internationalization
- Custom i18n solution using context/JSON files
- No i18n libraries without approval
- Keep all translations in the translation files

### 7. Animations
- CSS transitions/animations preferred
- Framer Motion only for complex animations
- No other animation libraries without approval

### 8. Testing
- Jest + React Testing Library for unit tests
- Cypress for E2E testing if needed
- Tests required for all complex logic

### 9. Security
- All forms must have CSRF protection
- Sanitize all user inputs on server
- Follow OWASP Top 10 security practices

### 10. Performance
- Lazy load non-critical components
- Optimize images before uploading
- No heavy libraries without performance review

## ♻️ Code Quality Standards

1. **TypeScript Strict**: All code must pass strict TS checks
2. **ESLint**: Follow Airbnb style guide with custom modifications
3. **Small Components**: Max 150 lines per component file
4. **Clear Props**: Well-typed component props interfaces
5. **Documentation**: JSDoc for all complex functions/components
6. **No Any Types**: Proper typing for all variables/functions
7. **Responsive First**: Mobile-first responsive design approach

## 🚫 Banned Practices

- No jQuery or legacy JavaScript
- No inline styles (use Tailwind classes)
- No complex state management solutions without approval
- No unnecessary dependencies
- No console.log in production code
- No committing .env files

---

## 📁 File Naming Conventions

- **Directory Names**: MUST be all lower-case (e.g., `src/pages`, `src/components`, `src/utils`).
- **File Names**: May use mixed-case (e.g., `UserProfile.tsx`, `Button.jsx`).
- **Component Files**: Should be named after the component (e.g., `Button.jsx` for a `Button` component).

## 🏗️ Component Architecture

- **Immediate Component Creation**: Always create a new, separate file for every new component or hook, no matter how small.
- **Single Responsibility**: Components should be small and focused, ideally less than 100 lines of code.
- **No Nested Components**: Avoid defining new components within existing component files.
- **Refactoring**: Be prepared to refactor large files into smaller, more manageable components when they exceed size limits or become too complex.

## 💡 General Coding Principles

- **Simplicity & Elegance**: Prioritize simple, elegant solutions over overly complex or over-engineered ones.
- **Responsiveness**: All designs and components must be fully responsive and mobile-first.
- **User Feedback**: Use toast notifications or similar UI elements to inform users about important events (e.g., success, error, loading).
- **Minimum Changes**: When implementing a feature, make the minimum amount of changes needed to achieve the user's request. Avoid adding extra features or complexity unless explicitly asked.
- **Full Functionality**: All implemented features must be fully functional with complete code; no placeholders, partial implementations, or TODO comments.

## 🐛 Error Handling

- **Throw Errors**: Do not catch errors with `try/catch` blocks unless specifically requested for a particular user-facing flow. Errors should generally be allowed to bubble up so they can be caught and addressed by the development system (e.g., Dyad).
- **Clear Messages**: When an error occurs, ensure that any user-facing messages are clear and helpful.