BX.Aspro.Utils.readyDOM(() => {
  const requestPopover = function(event) {
    const nodePopoverTrigger = event.target.closest('.xpopover-toggle.phones__phone-first');
    if (!nodePopoverTrigger) {
      return;
    }

    BX.unbind(document, 'click', requestPopover);

    BX.Aspro.Loader.addExt('popover').then(() => {
      nodePopoverTrigger.click();
    });
  }
  BX.bind(document, "click", requestPopover);
});
