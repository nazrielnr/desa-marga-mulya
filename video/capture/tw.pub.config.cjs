module.exports = Object.assign({
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        forest: {
                            50: '#F0F5F2',
                            100: '#E1EBE5',
                            200: '#C3D7CB',
                            300: '#9ABFB0',
                            400: '#6DA28F',
                            500: '#2FA368',
                            600: '#1F7A4D',
                            700: '#175435',
                            800: '#0F3822',
                            900: '#092617',
                            950: '#04140C',
                        },
                        sand: {
                            500: '#C9A25D',
                            600: '#B08845',
                        }
                    }
                }
            }
        }, {content:['../app/**/*.php','../public/assets/js/*.js']});
