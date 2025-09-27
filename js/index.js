const tl = gsap.timeline();

tl.from("#main-heading", { duration: 0.6, y: 60, opacity: 0 })
  .from("#sub-heading", { duration: 0.6, y: 60, opacity: 0 }, "-=0.3")
  .from("#text-para", { duration: 0.4, y: 60, opacity: 0 }, "-=0.2")
  .from(".btn", { duration: 0.4, y: 60, opacity: 0, stagger: 0.2 }, "-=0.2")
  .from("#logo", { duration: 0.6, opacity: 0 }, "-=0.4");
