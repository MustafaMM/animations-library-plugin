# Elementor Animation Library

A simple WordPress plugin for Elementor that lets site admins manage a reusable animation class library.

## What It Does

- Adds an **Animations** menu in WordPress admin.
- Shows animation cards grouped by category.
- Lets admins activate or deactivate each animation.
- Provides a **Copy Class** button for each animation.
- Loads CSS only for active animations on the frontend.
- Works with Elementor's **Advanced > CSS Classes** field.
- Respects reduced-motion accessibility preferences.

## How To Install

1. In WordPress admin, go to **Plugins > Add New**.
2. Click **Upload Plugin**.
3. Upload `elementor-animation-library.zip`.
4. Activate the plugin.
5. Open **Animations** from the WordPress admin menu.

## How To Use

1. Go to **Animations** in WordPress admin.
2. Activate the animations you want available on the site.
3. Click **Copy Class** on an animation card.
4. Open a widget, section, or container in Elementor.
5. Paste the class into **Advanced > CSS Classes**.
6. Save or update the Elementor page.

If an animation is deactivated, its class will not load on the frontend, so elements using that class will not animate.

## Included Animation Categories

- Text
- Image
- Button
- Container
- Hover effects
- Scroll / reveal style effects

## Notes

This MVP does not add custom Elementor widgets. It uses Elementor's existing CSS class field, which keeps the plugin lightweight and easy to use across different Elementor layouts.

