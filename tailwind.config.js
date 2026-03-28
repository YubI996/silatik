const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        boxShadow: {
            sm: "0 1px 2px 0 rgba(0, 0, 0, 0.05)",
            DEFAULT:
                "0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06)",
            md: "0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)",
            lg: "0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)",
            xl: "0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)",
            t: "0 -1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06)",
            orange: "0px 20px 20px -15px rgba(245,56,56,0.81) ",
            "orange-md": "0px 20px 40px -15px rgba(245,56,56,0.81) ",
            none: "none",
        },
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors:{
                'white':"#ffffff",
                'primary' : {
                    DEFAULT:'#1268b3',
                    'main':'#1268b3',
                    'surface':'#f7fafc',
                    'border':'#c7ddf0',
                    'hover':'#0a4f86',
                    'pressed':'#0f416a',
                    'focus':'#edf5fc',
                    'disabled':'#c7ddf0',
                },
                'secondary' : {
                    DEFAULT:'#f47920',
                    'main':'#f47920',
                    'surface':'#fcf4ed',
                    'border':'#ffe4d1',
                    'hover':'#d36428',
                    'pressed':'#be5a27',
                    'focus':'#fcefe5',
                    'disabled':'#ffe4d1',
                },
                'success' : {
                    DEFAULT:'#7aa659',
                    'main':'#7aa659',
                    'surface':'#7aa659',
                    'border':'#7aa659',
                    'hover':'#7aa659',  
                    'pressed':'#7aa659',
                    'focus':'#7aa659',
                    'disabled':'#7aa659',
                },
                'danger' : {
                    DEFAULT:'#cb3a31',
                    'main':'#cb3a31',
                    'surface':'#fff5f5',
                    'border':'#f5cbc9',
                    'hover':'#a32821',
                    'pressed':'#80251e',
                    'focus':'#f5dedc',
                    'disabled':'#f5cbc9',
                },
                transparent: "transparent",
                black: {
                    500: "#4F5665",
                    600: "#0B132A",
                },
                orange: {
                    100: "#FFECEC",
                    500: "#F53855",
                },
                green: {
                    500: "#2FAB73",
                },
                gray : {
                    100:'#EEEFF',
                    200:'#f6f6f6',
                    300:'#efeff0',
                    400:'#e4e4e4',
                    410:'#AFB5C0',
                    500:'#c9c9cb',
                    600:'#a9a9ac',
                    700:'#8a8a8d',
                    800:'#6c6c70',
                    900:'#4f4f54',
                },
            }
        },
    },
    safelist: [
        {
            pattern: /w-(20|64)/
        },
        {
            pattern: /pl-(20|64)/
        },
    ],
    plugins: [require('@tailwindcss/forms'), require('@tailwindcss/typography'), require('@tailwindcss/aspect-ratio')],
};
