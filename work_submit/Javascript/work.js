const onceObserver = new IntersectionObserver(
    (entries, observer) => {
        entries.forEach((entry) => {
            if (entry.intersectionRatio >= 0.5) {
                entry.target.classList.add("content_text_after");
                observer.unobserve(entry.target); // 一度きりで監視解除
            }
        });
    },
    {
        root: document.querySelector(".content_text_after"), // 親要素基準で判定します
        rootMargin: "0px",
        threshold: 0.5
    }
);

document.querySelectorAll(".content_text_after").forEach((el) => onceObserver.observe(el));




