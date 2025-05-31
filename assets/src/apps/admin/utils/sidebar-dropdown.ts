const toggleSideBar = () => {
  const toggleButtons = document.querySelectorAll<HTMLButtonElement>(
    "[data-dropdown-toggle]"
  );

  toggleButtons.forEach((button) => {
    button.addEventListener("click", (e) => {
      e.preventDefault();

      const targetId = button.dataset.dropdownId;
      const chevronId = `chevron-${targetId?.split("-").pop()}`;

      if (!targetId) return;

      const panel = document.querySelector<HTMLElement>(
        `[id="${targetId}"][data-dropdown-panel]`
      );
      const chevron = document.querySelector<HTMLElement>(
        `[data-chevron-id="${chevronId}"]`
      );

      if (!panel) return;

      const isOpen = panel.classList.contains("grid-rows-[1fr]");

      // Toggle panel
      panel.classList.toggle("grid-rows-[1fr]", !isOpen);
      panel.classList.toggle("opacity-100", !isOpen);
      panel.classList.toggle("grid-rows-[0fr]", isOpen);
      panel.classList.toggle("opacity-0", isOpen);

      // Toggle chevron rotation
      if (chevron) {
        chevron.classList.toggle("-rotate-180", !isOpen);
      }
    });
  });
}

document.addEventListener("turbo:load", toggleSideBar);