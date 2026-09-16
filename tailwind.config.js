module.exports = {
    content: [
        "./*.php",
        "./template-parts/**/*.php",
        "./template-pages/**/*.php",
        "./inc/**/*.php",
        "./assets/js/**/*.js",
    ],
    theme: {
        extend: {
            colors: {
                surface: "#08080a",
                raise: "#0e0e12",
                panel: "#141419",
                panel2: "#1c1c22",
                subtle: "#26262e",
                hair: "#1e1e25",
                muted: "#8a8a97",
                accent: "#a1a1aa",
                bright: "#fafafa",
                pop: "#22d3ee",
                warm: "#f472b6",
                chip: {
                    violet: "#a78bfa",
                    amber: "#fbbf24",
                    rose: "#ff6ec7",
                    teal: "#5eead4",
                },
            },
            fontFamily: {
                display: ['"Space Grotesk"', "ui-sans-serif", "system-ui", "sans-serif"],
                mono: ['"JetBrains Mono"', "ui-monospace", "SFMono-Regular", "Menlo", "Monaco", "Consolas", "monospace"],
            },
            borderRadius: {
                sharp: "10px",
            },
            boxShadow: {
                lift: "0 18px 40px -18px rgba(0,0,0,.9), 0 0 0 1px rgba(34,211,238,.16)",
                glow: "0 0 24px -6px rgba(34,211,238,.55)",
                pinkglow: "0 0 24px -6px rgba(244,114,182,.55)",
            },
            maxWidth: {
                content: "1280px",
                reading: "860px",
            },
            fontSize: {
                hero: ["clamp(2.5rem, 6vw, 4.5rem)", { lineHeight: "0.94", letterSpacing: "-0.03em" }],
                wordmark: ["19px", { lineHeight: "1", letterSpacing: "0.12em" }],
            },
            spacing: {
                sidebar: "16rem",
                masthead: "4rem",
            },
            backgroundImage: {
                "tone-cyan": "radial-gradient(120% 100% at 20% 0%, #12414f 0%, #101015 62%)",
                "tone-pink": "radial-gradient(120% 100% at 80% 0%, #401831 0%, #101015 62%)",
                "tone-zinc": "radial-gradient(120% 100% at 50% 0%, #33333a 0%, #101015 66%)",
                "tone-deep": "linear-gradient(135deg, #101015 0%, #21212a 50%, #101015 100%)",
            },
            transitionDuration: {
                DEFAULT: "180ms",
            },
            letterSpacing: {
                mega: "0.3em",
            },
        },
    },
    corePlugins: {
        container: false,
    },
    plugins: [],
};
