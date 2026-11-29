(() => {
  "use strict";
  const isEnglish = document.documentElement.lang.toLowerCase().startsWith("en");
  document.querySelectorAll("#jlms-catalog-filters, #jlms-category-catalog-filters").forEach((form) => {
    if (form.dataset.opJlmsDisclosure === "true") return;
    const hasActiveFilters = Array.from(form.elements).some((control) => {
      if (control.disabled || control.type === "hidden" || control.type === "submit" || control.type === "button") return false;
      if (control.type === "checkbox" || control.type === "radio") return control.checked;
      if (control.tagName === "SELECT") return control.selectedIndex > 0;
      return String(control.value || "").trim() !== "";
    });
    const disclosure = document.createElement("details");
    disclosure.className = "op-jdlearn-filters";
    disclosure.dataset.opJlmsDisclosure = "true";
    disclosure.open = hasActiveFilters;
    const summary = document.createElement("summary");
    summary.className = "op-jdlearn-filters__summary";
    const label = document.createElement("span");
    label.className = "op-jdlearn-filters__label";
    label.textContent = isEnglish ? "Course filters" : "Filtra i corsi";
    const hint = document.createElement("span");
    hint.className = "op-jdlearn-filters__hint";
    const updateHint = () => {
      hint.textContent = disclosure.open
        ? (isEnglish ? "Hide filters" : "Nascondi i filtri")
        : (isEnglish ? "Show filters" : "Mostra i filtri");
    };
    summary.append(label, hint);
    disclosure.addEventListener("toggle", updateHint);
    updateHint();
    disclosure.append(summary);
    form.parentNode.insertBefore(disclosure, form);
    disclosure.append(form);
  });
})();
