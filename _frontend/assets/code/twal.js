!function (t) {
    if (!document.getElementById("twal-styles")) {
        const t = document.createElement("style");
        t.id = "twal-styles";
        t.textContent = `
      .twal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.38); display: flex; align-items: center; justify-content: center; z-index: 99999; padding: 0px 8px 0px 8px; }
      .twal-modal { background: #fff; padding: 30px 20px; border-radius: 12px; width: 400px; max-width: calc(100% - 32px); text-align: center; box-shadow: 0 8px 24px rgba(0,0,0,0.18); animation: twal-pop 0.18s ease; font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; position:relative; }
      .twal-title { font-size: 27px; margin: 4px 0 8px; font-weight: 600; color: #222; }
      .twal-text { font-size: 17px; margin: 0 0 28px; color: #444; line-height: 1.3; }
      .twal-icon { width: 100px; height: 100px; margin: 0 auto 12px; display: flex; align-items: center; justify-content: center; position:relative; }
      .twal-icon svg { width: 100px; height: 100px; display: block; }
      .twal-buttons { display: flex; justify-content: center; gap: 10px; margin-top: 12px; flex-wrap: wrap; }
      .twal-button { padding: 8px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 14px; }
      .twal-button:focus { outline: none; box-shadow: 0 0 0 1px rgba(48,133,214,0.4); }
      .twal-input { width: 92%; padding: 8px; margin: 10px 0 0; border-radius: 8px; border: 1px solid #ddd; font-size: 14px; }
      @keyframes twal-pop { from { transform: scale(0.96); opacity: 0; } to { transform: scale(1); opacity: 1; } }

      .twal-circle{stroke-width:4;fill:none;stroke-dasharray:190; stroke-dashoffset:190; animation: twal-circle-draw 0.6s ease forwards;}
      @keyframes twal-circle-draw { to { stroke-dashoffset:0; } }

      .twal-check{stroke-width:4;stroke-linecap:round;stroke-linejoin:round;fill:none;stroke-dasharray:46;stroke-dashoffset:36; animation: twal-check-draw 0.4s 0.4s ease forwards;}
      @keyframes twal-check-draw { to { stroke-dashoffset:0; } }

      .twal-x-line{stroke-width:4;stroke-linecap:round;fill:none;stroke-dasharray:42;stroke-dashoffset:42; animation: twal-x-draw 0.4s 0.6s ease forwards;}
      @keyframes twal-x-draw { to { stroke-dashoffset:0; } }

      .twal-exclaim,.twal-i,.twal-q{opacity:0; animation: twal-fade-in 0.4s 0.6s ease forwards;}
      @keyframes twal-fade-in { to { opacity:1; } }

      .twal-exclaim{fill:#ff9800;}
      .twal-i{fill:#2196f3;}
      .twal-q{stroke:#9c27b0;stroke-width:4;stroke-linecap:round;fill:none;}

      @media (max-width:420px) {
        .twal-modal { width: calc(100% - 24px); }
        .twal-title { font-size: 20px; }
        .twal-text { font-size: 16px; }
      }

      @keyframes twal-slide-down { from { transform: translateY(-40px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
      .twal-slide { animation: twal-slide-down 0.25s ease; }

      @keyframes twal-shake { 0%, 100% { transform: translateX(0); } 20%, 60% { transform: translateX(-6px); } 40%, 80% { transform: translateX(6px); } }
      .twal-shake { animation: twal-shake 0.4s ease; }

      @keyframes twal-pulse { 0% { transform: scale(1); } 50% { transform: scale(1.05); } 100% { transform: scale(1); } }
      .twal-pulse { animation: twal-pulse 0.6s ease; }

      @keyframes twal-spin { 0% { transform: rotate(0); } 100% { transform: rotate(360deg); } }
      .twal-spinner { width: 40px; height: 40px; border: 4px solid #ddd; border-top: 4px solid #3085d6; border-radius: 50%; animation: twal-spin 1s linear infinite; margin: 0 auto 12px; }

      .twal-dark .twal-modal { background: #222; color: #eee; }
      .twal-dark .twal-title { color: #fff; }
      .twal-dark .twal-text { color: #ccc; }

      .twal-hacker .twal-modal { background: #222; color: #eee; }
      .twal-hacker .twal-title { color: #00fa0cff; }
      .twal-hacker .twal-text { color: #00ff88; }

      .twal-red .twal-modal { background: #222; color: #eee; }
      .twal-red .twal-title { color: #ff1100ff; }
      .twal-red .twal-text { color: #fa3e00ff; }

      @keyframes twal-fade { from { opacity: 0; } to { opacity: 1; } }
      .twal-fade { animation: twal-fade 0.3s ease; }

      @keyframes twal-zoom { from { transform: scale(0.7); opacity: 0; } to { transform: scale(1); opacity: 1; } }
      .twal-zoom { animation: twal-zoom 0.25s ease; }

      @keyframes twal-bounce { 0% { transform: scale(0.8); opacity: 0; } 50% { transform: scale(1.1); opacity: 1; } 100% { transform: scale(1); } }
      .twal-bounce { animation: twal-bounce 0.4s ease; }

      @keyframes twal-flip { from { transform: rotateY(-90deg); opacity: 0; } to { transform: rotateY(0); opacity: 1; } }
      .twal-flip { animation: twal-flip 0.5s ease; transform-style: preserve-3d; }

      .twal-danger-glow { animation: twal-danger-pulse 1s infinite; }
      @keyframes twal-danger-pulse { 0%, 100% { box-shadow: 0 0 0px rgba(244,67,54,0); } 50% { box-shadow: 0 0 20px rgba(255, 0, 0, 0.8); } }

      .twal-question-mark { animation: twal-question-bounce 0.6s ease; transform-origin: center; }
      @keyframes twal-question-bounce { 0% { transform: scale(0.5) rotate(-20deg); opacity: 0; } 50% { transform: scale(1.2) rotate(10deg); opacity: 1; } 100% { transform: scale(1) rotate(0); } }

      .twal-firework { position: absolute; width: 30px; height: 30px; background: gold; border-radius: 50%; pointer-events: none; animation: twal-firework-burst 0.8s ease-out forwards; }
      @keyframes twal-firework-burst { 0% { transform: scale(0) translate(0,0); opacity: 1; } 100% { transform: scale(1.5) translate(var(--x), var(--y)); opacity: 0; } }
    `;
        document.head.appendChild(t);
    }

    function ucfirst(str) {
        if (!str) return str;
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    function e(t = {}) {
        return new Promise(e => {
            const n = Object.assign({
                title: "",
                text: "",
                icon: "",
                buttons: ["OKAY"],
                content: null,
                timer: null,
                html: false,
                confirmation: !1,
                cancelButton: null,
                okayButton: null,
                effect: null,
                effects: null,
                font: "",
                theme: null
            }, t);

            const i = document.createElement("div");
            i.className = "twal-overlay";
            if (n.theme === "dark") i.classList.add("twal-dark");
            if (n.theme === "hacker") i.classList.add("twal-hacker");
            if (n.theme === "red") i.classList.add("twal-red");
            if(n.font) i.style.fontFamily = n.font;

            const a = document.createElement("div");
            a.className = "twal-modal";
            if (n.effect === "slide") a.classList.add("twal-slide");
            if (n.effect === "shake") a.classList.add("twal-shake");
            if (n.effect === "pulse") a.classList.add("twal-pulse");
            if (n.effect === "fade") a.classList.add("twal-fade");
            if (n.effect === "zoom") a.classList.add("twal-zoom");
            if (n.effect === "bounce") a.classList.add("twal-bounce");
            if (n.effect === "flip") a.classList.add("twal-flip");

            if (n.icon) {
                const t = document.createElement("div");
                t.className = "twal-icon twal--" + n.icon;
                if (n.icon === "loading") {
                    const loader = document.createElement("div");
                    loader.className = "twal-spinner";
                    t.appendChild(loader);
                } else {
                    t.appendChild(function (t) {
                        const e = "http://www.w3.org/2000/svg",
                            n = document.createElementNS(e, "svg");
                        n.setAttribute("viewBox", "0 0 84 84");
                        n.setAttribute("aria-hidden", "true");

                        const i = document.createElementNS(e, "circle");
                        i.setAttribute("cx", "42");
                        i.setAttribute("cy", "42");
                        i.setAttribute("r", "30");
                        i.setAttribute("fill", "none");
                        i.setAttribute("stroke-width", "4");

                        let a = "#ccc";
                        switch (t) {
                            case "success": a = "#4caf50"; break;
                            case "error": a = "#f44336"; break;
                            case "warning": a = "#ff9800"; break;
                            case "info": a = "#2196f3"; break;
                            case "question": a = "#9c27b0";
                        }

                        i.setAttribute("stroke", a);
                        i.setAttribute("class", "twal-circle");
                        n.appendChild(i);

                        if ("success" === t) {
                            const t = document.createElementNS(e, "path");
                            t.setAttribute("d", "M26 42 L38 54 L56 32");
                            t.setAttribute("class", "twal-check");
                            t.setAttribute("stroke", "#4caf50");
                            t.setAttribute("fill", "none");
                            n.appendChild(t);

                        } else if ("error" === t) {
                            const t = document.createElementNS(e, "path");
                            t.setAttribute("d", "M32 32 L52 52");
                            t.setAttribute("class", "twal-x-line");
                            t.setAttribute("stroke", "#f44336");
                            t.setAttribute("fill", "none");

                            const i = document.createElementNS(e, "path");
                            i.setAttribute("d", "M52 32 L32 52");
                            i.setAttribute("class", "twal-x-line");
                            i.setAttribute("stroke", "#f44336");
                            i.setAttribute("fill", "none");

                            n.appendChild(t);
                            n.appendChild(i);

                        } else if ("warning" === t) {
                            const t = document.createElementNS(e, "rect");
                            t.setAttribute("x", "40");
                            t.setAttribute("y", "28");
                            t.setAttribute("width", "4");
                            t.setAttribute("height", "18");
                            t.setAttribute("rx", "2");
                            t.setAttribute("class", "twal-exclaim");
                            n.appendChild(t);

                            const i = document.createElementNS(e, "rect");
                            i.setAttribute("x", "40");
                            i.setAttribute("y", "50");
                            i.setAttribute("width", "4");
                            i.setAttribute("height", "4");
                            i.setAttribute("rx", "2");
                            i.setAttribute("class", "twal-exclaim");
                            n.appendChild(i);
                        } else if ("info" === t) {
                            const t = document.createElementNS(e, "rect");
                            t.setAttribute("x", "40");
                            t.setAttribute("y", "26");
                            t.setAttribute("width", "4");
                            t.setAttribute("height", "18");
                            t.setAttribute("rx", "2");
                            t.setAttribute("class", "twal-i");
                            n.appendChild(t);

                            const i = document.createElementNS(e, "circle");
                            i.setAttribute("cx", "42");
                            i.setAttribute("cy", "52");
                            i.setAttribute("r", "3");
                            i.setAttribute("class", "twal-i");
                            n.appendChild(i);
                        } else if ("question" === t) {
                            const t = document.createElementNS(e, "path");
                            t.setAttribute("d", "M34 32 C34 26, 50 26, 50 34 C50 40, 42 42, 42 48");
                            t.setAttribute("class", "twal-q");
                            t.setAttribute("stroke", "#9c27b0");
                            t.setAttribute("fill", "none");
                            t.setAttribute("stroke-width", "4");
                            t.setAttribute("stroke-linecap", "round");
                            n.appendChild(t);

                            const i = document.createElementNS(e, "circle");
                            i.setAttribute("cx", "42");
                            i.setAttribute("cy", "58");
                            i.setAttribute("r", "3");
                            i.setAttribute("class", "twal-q");
                            n.appendChild(i);
                        }

                        return n;
                    }(n.icon));
                }
                a.appendChild(t);
            }

            if (n.effects) {
                const list = Array.isArray(n.effects) ? n.effects : [n.effects];
                list.forEach(effect => {
                    if (effect === "fireworks") {
                        setTimeout(() => {
                            try {
                                const modal = a;
                                for (let j = 0; j < 6; j++) {
                                    const fw = document.createElement("div");
                                    fw.className = "twal-firework";
                                    fw.style.setProperty("--x", (Math.random() * 120 - 60) + "px");
                                    fw.style.setProperty("--y", (Math.random() * -80) + "px");
                                    fw.style.left = "50%";
                                    fw.style.top = "20%";
                                    fw.style.transform = "translate(-50%, -50%)";
                                    modal.appendChild(fw);
                                    setTimeout(() => fw.remove(), 800);
                                }
                            } catch (err) { }
                        }, 600);
                    }
                    if (effect === "danger-glow") {
                        setTimeout(() => {
                            try {
                                a.classList.add("twal-danger-glow");
                            } catch (err) { }
                        }, 600);
                    }
                    if (effect === "question-wobble") {
                        setTimeout(() => {
                            try {
                                const marks = a.querySelectorAll(".twal-q");
                                marks.forEach(m => m.classList.add("twal-question-mark"));
                            } catch (err) { }
                        }, 600);
                    }
                });
            }

            n.title = n.title == false ? ucfirst(t.icon) : n.title;
            n.title = n.title == "Question" ? "Are you sure?" : n.title;
            if (n.title) {
                const t = document.createElement("div");
                t.className = "twal-title";
                if (n.html) {
                    t.innerHTML = n.title;
                } else {
                    t.textContent = n.title;
                }
                a.appendChild(t);
            }

            if (n.text) {
                const t = document.createElement("div");
                t.className = "twal-text";
                if (n.html) {
                    t.innerHTML = n.text;
                } else {
                    t.textContent = n.text;
                }
                a.appendChild(t);
            }

            let s = null;
            if ("input" === n.content) {
                s = document.createElement("input");
                s.className = "twal-input";
                s.type = "text";
                s.autofocus = !0;
                a.appendChild(s);

                s.addEventListener("keydown", t => {
                    "Enter" === t.key && c(s.value, !1);
                });
            }

            const o = document.createElement("div");
            o.className = "twal-buttons";
            let r = [];

            if (n.confirmation) {
                const t = n.cancelButton,
                    e = n.okayButton;

                let i = { text: "Cancel", value: 0, bg: "#ccc", color: "#000" },
                    aBtn = { text: "Confirm", value: 1, bg: "#3085d6", color: "#fff" };

                t && ("string" == typeof t ? i.text = t : (i.text = t.text || "Cancel", i.bg = t.bg || "#ccc", i.color = t.color || "#000", i.value = t.value ?? 0));
                e && ("string" == typeof e ? aBtn.text = e : (aBtn.text = e.text || "Confirm", aBtn.bg = e.bg || "#3085d6", aBtn.color = e.color || "#fff", aBtn.value = e.value ?? 1));

                r.push(i, aBtn);
            } else if (Array.isArray(n.buttons)) {
                r = n.buttons.map(t => ({ text: t, value: t, bg: "#5dade2", color: "#fff" }));
            } else if ("object" == typeof n.buttons) {
                for (let t in n.buttons) {
                    const e = n.buttons[t];
                    r.push({ text: t, value: e.value ?? 1, bg: e.bg || "#5dade2", color: e.color || "#fff" });
                }
            }

            r.forEach(t => {
                const eBtn = document.createElement("button");
                eBtn.className = "twal-button";
                eBtn.textContent = t.text;
                eBtn.style.background = t.bg;
                eBtn.style.color = t.color;
                eBtn.addEventListener("click", () => c(t.value, 1 === t.value));
                o.appendChild(eBtn);
            });

            a.appendChild(o);
            i.appendChild(a);
            document.body.appendChild(i);

            setTimeout(() => {
                if (s) s.focus();
                else {
                    const t = a.querySelector(".twal-button");
                    t && t.focus();
                }
            }, 20);

            let l = null;

            function c(t, n) {
                l && clearTimeout(l);
                document.body.contains(i) && document.body.removeChild(i);
                e({ value: t, isConfirmed: n, ok: n, confirm: n, confirmed: n });
            }

            n.timer && Number.isFinite(n.timer) && n.timer > 0 && (l = setTimeout(() => c(null, !1), n.timer));
        });
    }

    function normalize(arg) {
        if (arg && typeof arg === "object" && !Array.isArray(arg)) {
            return arg;
        }
        return { text: String(arg ?? "") };
    }

    const n = {
        msg: e,
        success: t => e(Object.assign({ icon: "success", effect: "bounce" }, normalize(t))),
        ok: t => e(Object.assign({ icon: "success", effect: "bounce" }, normalize(t))),
        error: t => e(Object.assign({ icon: "error", effect: "bounce" }, normalize(t))),
        err: t => e(Object.assign({ icon: "error", effect: "bounce" }, normalize(t))),
        warning: t => e(Object.assign({ icon: "warning", effect: "bounce" }, normalize(t))),
        warn: t => e(Object.assign({ icon: "warning", effect: "bounce" }, normalize(t))),
        info: t => e(Object.assign({ icon: "info", effect: "bounce" }, normalize(t))),
        question: t => e(Object.assign({ icon: "question", effect: "bounce", confirmation: true }, normalize(t))),
        ask: t => e(Object.assign({ icon: "question", effect: "bounce", confirmation: true }, normalize(t))),
        loading: t => e(Object.assign({ icon: "loading", buttons: [], title: "Loading...", text: "" }, normalize(t)))
    };

    t.twal = n;

}(window);
