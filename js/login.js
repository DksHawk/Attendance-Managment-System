const t1 = gsap.timeline();

t1.from("#right-box", { duration: 1, x: "-100vw"})
t1.from("#left-box", { duration: 1, x: "100vw"}, "-=1")

t1.to("#right-content", { duration: 0.2, opacity: 1,})
t1.to("#left-content", { duration: 0.2, opacity: 1 },"-=0.2")
