import defaultTheme from 'tailwindcss/defaultTheme';

export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './app/**/*.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primaryColor: '#1E774D',
                primaryColorDark: '#13452D',
                primaryColorLight: '#5FBD92',
                'jt-white-dirty': '#F7F7F7',
                primaryColorLime: '#397B43',

                'jt-grey': '#D9D9D9',

                'jt-blue': '#0078D7',
                'jt-gold': '#FFF100',
                'jt-orange': '#F7630C',
                'jt-purple': '#886CE4',
                'jt-red': '#b81a1a',
                'jt-brown': '#8E562E',
                'jt-green': '#16C60C',
                'jt-dark': '#383838',
                'jt-violet': '#886CE4',
                'jt-amber': '#FB923C',
            },
            screens: {
                lgTablet: '1180px',
                '3xl': '1600px',
            },
        },
    },
};
