/**
 * PixelPeaks Base theme scripts.
 */
(function () {
  const toggleButton = document.querySelector(".menu-toggle");
  const navigation = document.querySelector("#primary-navigation");

  if (!toggleButton || !navigation) {
    return;
  }

  toggleButton.addEventListener("click", function () {
    const isExpanded = toggleButton.getAttribute("aria-expanded") === "true";
    const nextState = !isExpanded;

    toggleButton.setAttribute("aria-expanded", String(nextState));
    navigation.classList.toggle("is-active", nextState);
  });
})();
