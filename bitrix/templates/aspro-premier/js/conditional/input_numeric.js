function input_numeric(selector, customRegExp) {
  if (!selector) return;

  try {
    const nodes = Array.from(
      document.querySelectorAll(selector),
      node => node.nodeType === node.ELEMENT_NODE && node instanceof HTMLInputElement && node
    );
    nodes.forEach(eventsHandler);
  } catch (e) {
    console.error(e);
  }

  function eventsHandler(node) {
    ["input", "keydown", "keyup", "mousedown", "mouseup", "select", "contextmenu", "drop", "focusout"].forEach(
      function (event) {
        node.addEventListener(event, eventHandler);
      }
    );
  }

  function eventHandler(e) {
    if (regexp.test(this.value)) {
      this.oldValue = this.value;
      this.oldSelectionStart = this.selectionStart;
      this.oldSelectionEnd = this.selectionEnd;
    } else if (this.oldValue) {
      this.value = this.oldValue;
      this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
    } else {
      // Rejected value - nothing to restore
      const value = parseFloat(this.value)
      if (!Number.isNaN(value)) {
        this.value = value;
      } else {
        this.value = '';
      }
    }
  }

  let regexp = /^-?\d*[.,]?\d*$/;
  if (customRegExp && customRegExp instanceof RegExp) {
    regexp = customRegExp;
  }
}
