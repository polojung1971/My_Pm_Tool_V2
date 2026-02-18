# Modern Web Design Guidelines

This document outlines the design standards for the "Antigravity" web template. Adhere to these guidelines to ensure a premium, modern, and consistent user experience.

## 1. Color Palette

We use a curated palette of 5 harmonious colors.

### The 5 Basic Color Tones
| Role | Color Name | Hex Code | Tailwind Class (approx) | Usage |
| :--- | :--- | :--- | :--- | :--- |
| **Main 1** | **Deep Void** | `#0f172a` | `bg-slate-900` | **Primary Background (Dark Mode)**, Header, Footer |
| **Main 2** | **Electric Violet**| `#7c3aed` | `text-violet-600` | **Primary Action**, Buttons, Links, Highlights |
| Accent | Emerald Shine | `#10b981` | `text-emerald-500` | Success states, Positive indicators, "Fresh" accents |
| Neutral | Mist Gray | `#94a3b8` | `text-slate-400` | Secondary text, Borders, Dividers |
| Light | Stardust White | `#f8fafc` | `bg-slate-50` | **Primary Background (Light Mode)**, Cards, Text on Dark |

### The 2 Main Colors
The visual identity is anchored by:
1.  **Deep Void (`#0f172a`)**: Provides a modern, sleek depth.
2.  **Electric Violet (`#7c3aed`)**: Adds vibrant energy and drives user attention.

## 2. Design Philosophy

### Modern Web Design Themes
-   **Glassmorphism**: Use translucent backgrounds with blur effects (`backdrop-filter: blur(10px)`) to create depth and hierarchy.
-   **Neomorphism (Subtle)**: Soft shadows and rounded corners (`border-radius: 12px` or more) to make elements feel tactile.
-   **Dark Mode First**: Design with dark mode as a priority, ensuring high contrast and reduced eye strain.
-   **Micro-Interactions**: Elements should respond to user interaction (hover, click, focus) with smooth transitions (`transition: all 0.3s ease`).
-   **Whitespace**: Use generous padding and margins to let the content breathe. Avoid clutter.

### Typography
-   **Headings**: Bold, clear, and distinct. Use modern sans-serif fonts (e.g., Inter, Roboto).
-   **Body**: Readable height and spacing. High contrast against the background.

## 3. Implementation Rules
1.  **Tailwind CSS**: Use utility classes for structure, spacing, and responsive layout.
2.  **Bootstrap**: Use only when necessary for complex components (modals, carousels) that require pre-built JS functionality, but override styles with Tailwind to match the theme.
3.  **Dark Mode Toggle**: Every page MUST have a functioning dark mode toggle.
