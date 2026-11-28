module.exports = Object.assign({
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Young Serif', 'Georgia', 'serif'],
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        canvas: '#FBFCF7',
                        subtle: '#F2F6EA',
                        surface: '#E8EFDD',
                        ink: '#14301F',
                        secondary: '#3E5446',
                        tertiary: '#66796D',
                        line: '#DDE4D3',
                        neutral: {
                            50: '#F7F9F2', 100: '#EEF3E4', 200: '#DDE4D3', 300: '#C3CDB8',
                            400: '#8FA096', 500: '#66796D', 600: '#4F6256', 700: '#3E5446',
                            800: '#254434', 900: '#14301F', 950: '#0C1F14'
                        },
                        padi: { DEFAULT: '#2E7D4F', gelap: '#1B5434' },
                        air: '#2B8A96',
                        gabah: '#F2B544',
                        desa: {
                            50: '#F0FDF4',
                            100: '#DCFCE7',
                            200: '#BBF7D0',
                            500: '#22C55E',
                            600: '#16A34A',
                            700: '#15803D',
                            800: '#1B5434',
                            900: '#14301F',
                        }
                    }
                }
            }
        }, {content:['../app/**/*.php','../public/assets/js/*.js']});
