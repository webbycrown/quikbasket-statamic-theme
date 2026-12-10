/** @type {import('tailwindcss').Config} */

module.exports = {
  mode: "jit",
  darkMode: "class",
  content: ["../views/**/*.antlers.html", "../../content/**/*.md", "../../public/assets/js/custom.js", "../../public/assets/js/custom-2.js", "../../public/assets/js/theme-forms.js"],
  theme: {
    container: {
      center: true,
      padding: "1rem",
    },
    screens: {
      sm: "640px",
      // => @media (min-width: 640px) { ... }
      md: "768px",
      // => @media (min-width: 768px) { ... }
      lg: "992px",
      // => @media (min-width: 1199px) { ... }
      xl: "1170px",
      // => @media (min-width: 1240px) { ... }
      "1xl": "1260px",
      // => @media (min-width: 1440px) { ... }
      "2xl": "1672px",
    },

    extend: {
      colors: {
        offer_bg: "#D8C3A6",
        icons_bg: "#2F2F2F",

        violet: {
          400: "#EBF4F1",
          900: "#247A4D",
        },
        gray: {
          100: "#777777",
          200: "#454545",
          300: "#F3F3F3",
          400: "#676767",
          600: "#333333",
          700: "#232323",
          800: "#374151",
          900: "#1e1d1f",
        },
        lightgray: {
          100: "#37415199",
        },
        lightborder: {
          100: "#EBEBEB",
          200: "#D9D9D9",
        },
        yellow: {
          900: "#f9bc60",
        },
        darkyellow: {
          100: "#D8C4AB99",
          200: "#F3E2CD99",
        },
        caramel: {
          400: "#f2f5f4",
          900: "#7C9D96",
        },
        pink: {
          400: "#fbeef3",
          900: "#b95177",
        },
        purple: {
          400: "#f5f4f9",
          900: "#af85db",
        },
      },
      fontSize: {
        md: "16px",
        lg: "18px",
        xl: "30px",
        "1xl": "35px",
        "2xl": "38px",
        "3xl": "40px",
        "4xl": "55px",
        "8xl": "100px",
      },
    
      spacing: {
        full: "100%",
      },
      boxShadow: {
        green: "rgba(0, 70, 67, 0.10) 11px 0px 29px",
        box: "rgba(0, 70, 67, 0.10) 4px 0px 22px",
        boxhover: "rgba(0, 0, 0, 0.15) 0px 10px 18px",
        input: "rgba(0, 70, 67, 0.04) 0px 8px 20px",
        topbar: "rgba(0, 70, 67, 0.10) 4px 0px 54px",
        tabbox: "rgba(0, 0, 0, 0.06) 4px 0px 18px",
        review: "rgba(0, 70, 67, 0.08) 0px 0px 32px",
        btn: "rgba(0, 70, 67, 0.08) 5px 8px 12px",
        round: "rgb(0 0 0 / 0.1) 0px 0px 10px 2px",
      },
      borderRadius: {
        "5xl": "60px",
        xl: "10px",
        "1xl": "12px",
        "2xl": "15px",
        "4xl": "20px",
        1.5: "6px",
      },
      zIndex: {
        "-1": "-1",
        1: "1",
        2: "2",
        3: "3",
        4: "4",
        5: "5",
        6: "6",
        7: "7",
        8: "8",
        9: "9",
      },
      content: {},
      transitionDuration: {
        0: "0ms",
        3000: "3000ms",
      },
      width: {
        "1/6": "16.66%",
        "2/6": "33.333333%",
      },
      animation: {
        "spin-slow": "spin 12s linear infinite",
        slideDown: "slideDown  0.3s ease-out",
        animate: "animate 1s ease-out forwards",
        slide: "slide 0.5s ease-in-out ",
        slideIn: "slide 0.5s ease-in-out ",
        slideOut: "slide 0.5s ease-in-out ",
        showImage: "showImage .5s linear 1 forwards",
        showThumbnail: "showThumbnail .5s linear 1 forwards",
        effectNext: "effectNext 0.5s linear 1 forwards,",
        runningTime: "runningTime 3s linear 1 forwards",
        outFrame: "outFrame .5s linear 1 forwards",
        slideLeft: "slideLeft 0.5s ease-out forwards",
        slideRight: "slideRight 0.5s ease-out forwards",
        dropdown: "dropdown 0.2s ease-in-out",
        spin: "spin 10s linear infinite",
        fadeIn: "fadeIn 0.3s ease-out forwards",
        fadeOut: "fadeOut 0.3s ease-out forwards",
      },
      keyframes: {
        animate: {
          "0%": {
            opacity: "0",
            transform: "translate(0, 100px)",
            filter: "blur(33px)",
          },
          "100%": {
            opacity: "1",
            transform: "translate(0)",
            filter: "blur(0)",
          },
        },
        slide: {
          "0%": {
            transform: "translateX(-100%)",
            opacity: "0",
          },
          "100%": {
            transform: "translatX(0)",
            opacity: "100",
          },
          "0%": {
            transform: "translateX(-100%)",
            opacity: "0",
          },
        },
        slideLeft: {
          "0%": {
            transform: "translateX(100%)",
          },
          "100%": {
            transform: "translateX(0)",
          },
        },
        slideRight: {
          "0%": {
            transform: "translateX(-100%)",
          },
          "100%": {
            transform: "translateX(0)",
          },
        },
        slideIn: {
          transform: "translatX(0)",
          opacity: "100",
        },
        slideOut: {
          transform: "translateX(-100%)",
          opacity: "0",
        },
        showImage: {
          to: {
            bottom: "0",
            left: "0",
            width: "100%",
            height: "100%",
            rounded: "0",
          },
        },
        effectNext: {
          "0%": {
            transform: "translateX(150px)",
          },
        },
        showThumbnail: {
          from: {
            width: "0",
            opacity: "0",
          },
        },
        dropdown: {
          "0%": {
            opacity: "0",
            transform: "translateY(-20px)",
          },
          "100%": {
            opacity: "100",
            transform: "translateY(0px)",
          },
        },
        spin: {
          from: {
            transform: "rotate(0deg)",
          },
          to: {
            transform: "rotate(360deg)",
          },
        },
        fadeIn: {
          "0%": { opacity: "0", transform: "scale(0.95)" },
          "100%": { opacity: "1", transform: "scale(1)" },
        },
        fadeOut: {
          "0%": { opacity: "1", transform: "scale(1)" },
          "100%": { opacity: "0", transform: "scale(0.95)" },
        },
      },
      gridTemplateColumns: {
        "2-custom": "repeat(2, 130px)",
      },
    },
  },
  plugins: [],
};
