module.exports = {
  content: ["./dist/**/*.{php,html}"],
  safelist: [
    "bg-black/20",
    "backdrop-blur-sm", // Add any classes that are dynamically added by JS
  ],
  theme: {
    extend: {
      fontFamily: {
        sora: "Sora",
      },
      colors: {
        edm: {
          red: "rgb(231 79 61 / <alpha-value>)", // #E74F3D
          orange: "rgb(255 103 29 / <alpha-value>)", // #FF671D
          blue1: "rgb(0 38 62 / <alpha-value>)", // #00263E
          blue2: "rgb(0 72 118 / <alpha-value>)", // #004876
          blue3: "rgb(33 149 191 / <alpha-value>)", // #2195bf
          blue4: "rgb(143 224 255 / <alpha-value>)", // #8FE0FF
          gray1: "rgb(77 77 77 / <alpha-value>)", // #4d4d4d
          gray2: "rgb(157 157 157 / <alpha-value>)", // #9d9d9d
        },
      },
    },
  },
  plugins: [],
};
