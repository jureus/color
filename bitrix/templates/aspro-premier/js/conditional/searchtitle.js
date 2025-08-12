BX.Aspro.Utils.readyDOM(() => {
  const $fixedContainerHTML = $(".title-search-input_fixed").detach();
  $("#title-search_fixed").append($fixedContainerHTML);

  const $nodeDesktopFixedContainerHTML = $(".title-search-input_fixed-desktop").detach();
  $("#title-search_fixed-desktop").append($nodeDesktopFixedContainerHTML);

  const $containerHTML = $(".title-search-input").detach();
  $("#title-search").append($containerHTML);

  const $nodeMobileContainerHTML = $('.title-search-input-mobile').detach();
  $('#title-search-mobile').append($nodeMobileContainerHTML);

  BX.bindDelegate(
    document,
    "click",
    {
      class: new RegExp("header-search|inline-search-hide|bottom-icons-panel__content-link--search"),
    },
    function () {
      if (typeof CloseMobilePhone !== "undefined") {
        CloseMobilePhone();
      }

      const nodeInlineSearchBlock = document.querySelector(".inline-search-block");
      if (nodeInlineSearchBlock) {
        if (typeof $(this).data("type_search") != "undefined" && $(this).data("type_search") == "fixed") {
          nodeInlineSearchBlock.classList.add("fixed");
        }
        nodeInlineSearchBlock.classList.toggle("show");

        if (nodeInlineSearchBlock.classList.contains("show")) {
          setTimeout(() => {
            try {
              document.querySelector(".inline-search-block.fixed .search-input")?.focus();
            } catch (e) {
            }
          }, 400);
        } else {
          document.activeElement.blur();
        }
      }
    }
  );

  speechRecognitionHandler();
});

function speechRecognitionHandler() {
	/**
	 * @todo quick fix
	 */
	let $activeVoiceTrigger;

	window.SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

	let listening = false;

	const $voiceTrigger = $("._voice-trigger");
	const $searchInput = $(".search .search-input");

	if (window.SpeechRecognition) {
		/* setup Speech Recognition */
		var recognition = new SpeechRecognition();
		recognition.interimResults = true;
		recognition.lang = "ru-RU";
		recognition.addEventListener("result", convertVoiceToText);

		recognition.addEventListener("start", () => {
			listening = true;
			$searchInput.attr("placeholder", BX.message('CT_BST_SEARCH_VOICE_BUTTON'));
			$voiceTrigger.addClass("active");
		});

		recognition.addEventListener("end", () => {
			listening = false;
			$searchInput.attr("placeholder", BX.message('CT_BST_SEARCH_BUTTON'));
			$voiceTrigger.removeClass("active");
		});

		recognition.onerror = (event) => {
			listening = false;
			recognition.stop();

			console.log(event.error);

			/* Revert input and icon CSS if no speech is detected */
			if (event.error == "no-speech") {
				$voiceTrigger.removeClass("active");
				$searchInput.attr("placeholder", BX.message('CT_BST_SEARCH_BUTTON'));
			}
		};
	} else {
		$voiceTrigger.remove();
	}

	function convertVoiceToText(e) {
		var speechOutput = parseVoiceInput(e);
		$searchInput.val(speechOutput);

		if (e.results[0].isFinal) {
			$activeVoiceTrigger.closest('form').find('.search-input').trigger('focus');
		}
	}

	function parseVoiceInput(e) {
		return Array.from(e.results)
			.map((result) => result[0])
			.map((result) => result.transcript)
			.join("");
	}


	$voiceTrigger.each((key, el) => {
		$(el).on("click touch", (e) => {
			$activeVoiceTrigger = $(el);
			toggleListeningButton(e);
		});
	})

	function toggleListeningButton(e) {
		e.preventDefault();

		if (listening) {
			recognition.stop();
		} else {
			recognition.start();
		}
	}
}

$(document).on(
  "click",
  ".dropdown-select.searchtype .dropdown-menu-item:not(.dropdown-menu-item--current)",
  function () {
    let $this = $(this);
    let $title = $this.closest(".dropdown-select").find(".dropdown-select__title");
    let type = $this.data("type");
    let name = type === "all" ? BX.message("SEARCH_IN_SITE") : BX.message("SEARCH_IN_CATALOG");

    // hide menu
    if (!$title.hasClass("clicked")) {
      $title.trigger("click");
    }

    $.cookie("searchtitle_type", type);

    $this.closest(".dropdown-select").find("input[name=type]").val(type);

    // remove already visible results
    $(".title-search-result").addClass("hidden").empty();

    // fire new search request
    BX.fireEvent($this.closest(".dropdown-select").find("input[name=type]")[0], "change");

    $(".dropdown-select.searchtype").each(function () {
      $(this)
        .closest("form")
        .attr("action", type === "all" ? arAsproOptions.PAGES.SEARCH_PAGE_URL : arAsproOptions.PAGES.CATALOG_PAGE_URL);
      $(this).find(".dropdown-select__title>span").text(name);
      $(this).find("input[name=type]").val(type);

      $(this).find(".dropdown-menu-item").removeClass("dropdown-menu-item--current");
      $(this)
        .find(".dropdown-menu-item[data-type=" + type + "]")
        .addClass("dropdown-menu-item--current");
    });

    try {
      const input = this.closest('form')?.querySelector('input[name="q"]');
      if (input) {
        // move cursor to end
        input.setSelectionRange(input.value.length, input.value.length);
        input.focus();
      }
    } catch (e) {}
  }
);

if (!BX.Aspro.Utils.isFunction("JCTitleSearch2")) {
  function JCTitleSearch2(arParams) {
    var _this = this;

    this.arParams = {
      AJAX_PAGE: arParams.AJAX_PAGE,
      CONTAINER_ID: arParams.CONTAINER_ID,
      INPUT_ID: arParams.INPUT_ID,
      INPUT_ID_TMP: arParams.INPUT_ID_TMP,
      MIN_QUERY_LEN: parseInt(arParams.MIN_QUERY_LEN),
      DROPDOWN_TYPE: arParams.DROPDOWN_TYPE,
    };

    if (arParams.WAIT_IMAGE) this.arParams.WAIT_IMAGE = arParams.WAIT_IMAGE;
    if (arParams.MIN_QUERY_LEN <= 0) arParams.MIN_QUERY_LEN = 1;

    this.cache = [];
    this.cache_key = null;

    this.startText = "";
    this.running = false;
    this.needRunAgain = false;
    this.currentRow = -1;
    this.RESULT = null;
    this.CONTAINER = null;
    this.INPUT = null;
    this.TYPE = null;
    this.WAIT = null;

    this.ShowResult = function (result) {
      // check that the input is focused
      if (document.activeElement !== this.INPUT) {
        return;
      }

      if (BX.type.isString(result)) {
        _this.RESULT.innerHTML = result;
      }

      if (_this.RESULT.innerHTML !== "") {
        _this.RESULT.classList.remove("hidden");
      } else {
        _this.RESULT.classList.add("hidden");
      }

      var pos = _this.adjustResultNode();

      //adjust left column to be an outline
      var res_pos;
      var th;
      var tbl = BX.findChild(_this.RESULT, { tag: "table", class: "title-search-result" }, true);
      if (tbl) {
        th = BX.findChild(tbl, { tag: "th" }, true);
      }
      if (th) {
        var tbl_pos = BX.pos(tbl);
        tbl_pos.width = tbl_pos.right - tbl_pos.left;

        var th_pos = BX.pos(th);
        th_pos.width = th_pos.right - th_pos.left;
        th.style.width = th_pos.width + "px";

        _this.RESULT.style.width = pos.width + th_pos.width + "px";

        //Move table to left by width of the first column
        _this.RESULT.style.left = pos.left - th_pos.width - 1 + "px";

        //Shrink table when it's too wide
        if (tbl_pos.width - th_pos.width > pos.width) _this.RESULT.style.width = pos.width + th_pos.width - 1 + "px";

        //Check if table is too wide and shrink result div to it's width
        tbl_pos = BX.pos(tbl);
        res_pos = BX.pos(_this.RESULT);
        if (res_pos.right > tbl_pos.right) {
          _this.RESULT.style.width = tbl_pos.right - tbl_pos.left + "px";
        }
      }

      var fade;
      if (tbl) fade = BX.findChild(_this.RESULT, { class: "title-search-fader" }, true);
      if (fade && th) {
        res_pos = BX.pos(_this.RESULT);
        fade.style.left = res_pos.right - res_pos.left - 18 + "px";
        fade.style.width = 18 + "px";
        fade.style.top = 0 + "px";
        fade.style.height = res_pos.bottom - res_pos.top + "px";
        fade.classList.remove("hidden");
      }

      if (typeof InitScrollBar === "function") {
        InitScrollBar();
      }
    };

    this.onKeyPress = function (keyCode) {
      var tbl = BX.findChild(_this.RESULT, { tag: "table", class: "title-search-result" }, true);
      if (!tbl) return false;

      var i;
      var cnt = tbl.rows.length;

      switch (keyCode) {
        case 27: // escape key - close search div
          _this.RESULT.classList.add("hidden");
          _this.currentRow = -1;
          _this.UnSelectAll();
          return true;

        case 40: // down key - navigate down on search results
          if (_this.RESULT.classList.contains("hidden")) {
            _this.RESULT.classList.remove("hidden");
          }

          var first = -1;
          for (i = 0; i < cnt; i++) {
            if (!BX.findChild(tbl.rows[i], { class: "title-search-separator" }, true)) {
              if (first == -1) first = i;

              if (_this.currentRow < i) {
                _this.currentRow = i;
                break;
              } else if (tbl.rows[i].className == "title-search-selected") {
                tbl.rows[i].className = "";
              }
            }
          }

          if (i == cnt && _this.currentRow != i) _this.currentRow = first;

          tbl.rows[_this.currentRow].className = "title-search-selected";
          return true;

        case 38: // up key - navigate up on search results
          if (_this.RESULT.classList.contains("hidden")) {
            _this.RESULT.classList.remove("hidden");
          }

          var last = -1;
          for (i = cnt - 1; i >= 0; i--) {
            if (!BX.findChild(tbl.rows[i], { class: "title-search-separator" }, true)) {
              if (last == -1) last = i;

              if (_this.currentRow > i) {
                _this.currentRow = i;
                break;
              } else if (tbl.rows[i].className == "title-search-selected") {
                tbl.rows[i].className = "";
              }
            }
          }

          if (i < 0 && _this.currentRow != i) _this.currentRow = last;

          tbl.rows[_this.currentRow].className = "title-search-selected";
          return true;

        case 13: // enter key - choose current search result
          if (!_this.RESULT.classList.contains("hidden")) {
            for (i = 0; i < cnt; i++) {
              if (_this.currentRow == i) {
                if (!BX.findChild(tbl.rows[i], { class: "title-search-separator" }, true)) {
                  var a = BX.findChild(tbl.rows[i], { tag: "a" }, true);
                  if (a) {
                    window.location = a.href;
                    return true;
                  }
                }
              }
            }
          }
          return false;
      }

      return false;
    };

    this.onTimeout = function () {
      _this.onChange(function () {
        setTimeout(_this.onTimeout, 500);
      });
    };

    this.onChange = function (callback) {
      let searchForm = $(_this.INPUT).closest(".search");
      if (_this.INPUT.value !== "") {
        searchForm.find(".btn-clear-search").show();
      } else {
        searchForm.find(".btn-clear-search").hide();
      }

      if (_this.running) {
        _this.needRunAgain = true;
        return;
      }
      _this.running = true;

      let type = "catalog";
      if (this.TYPE) {
        type = this.TYPE.value;
      }

      if ((_this.INPUT.value != _this.oldValue && _this.INPUT.value != _this.startText) || type != _this.oldType) {
        _this.oldValue = _this.INPUT.value;
        _this.oldType = type;

        if (_this.INPUT.value.length >= _this.arParams.MIN_QUERY_LEN) {
          _this.cache_key = _this.arParams.INPUT_ID + "|" + _this.INPUT.value + "|" + type;
          if (_this.cache[_this.cache_key] == null) {
            if (_this.WAIT) {
              var pos = BX.pos(_this.INPUT);
              var height = pos.bottom - pos.top - 2;
              _this.WAIT.style.top = pos.top + 1 + "px";
              _this.WAIT.style.height = height + "px";
              _this.WAIT.style.width = height + "px";
              _this.WAIT.style.left = pos.right - height + 2 + "px";
              _this.WAIT.classList.remove("hidden");
            }

            BX.ajax.post(
              _this.arParams.AJAX_PAGE,
              {
                ajax_call: "y",
                INPUT_ID: _this.arParams.INPUT_ID_TMP,
                q: _this.INPUT.value,
                l: _this.arParams.MIN_QUERY_LEN,
                type: type,
              },
              function (result) {
                _this.cache[_this.cache_key] = result;

                BX.Aspro.Loader.add({
                  ext: "prices",
                }).then(function () {
                  _this.ShowResult(result);
                  _this.currentRow = -1;
                  _this.EnableMouseEvents();

                  if (_this.WAIT) {
                    _this.WAIT.classList.add("hidden");
                  }

                  if (!!callback) callback();
                  _this.running = false;
  
                  if (_this.needRunAgain) {
                    _this.needRunAgain = false;
                    _this.onChange(callback);
                  }
                });
              }
            );
            return;
          } else {
            _this.ShowResult(_this.cache[_this.cache_key]);
            _this.currentRow = -1;
            _this.EnableMouseEvents();
          }
        }
      }

      if (!!callback) callback();
      _this.running = false;
    };

    this.UnSelectAll = function () {
      var tbl = BX.findChild(_this.RESULT, { tag: "table", class: "title-search-result" }, true);
      if (tbl) {
        var cnt = tbl.rows.length;
        for (var i = 0; i < cnt; i++) tbl.rows[i].className = "";
      }
    };

    this.EnableMouseEvents = function () {
      var tbl = BX.findChild(_this.RESULT, { tag: "table", class: "title-search-result" }, true);
      if (tbl) {
        var cnt = tbl.rows.length;
        for (var i = 0; i < cnt; i++)
          if (!BX.findChild(tbl.rows[i], { class: "title-search-separator" }, true)) {
            tbl.rows[i].id = "row_" + i;
            tbl.rows[i].onmouseover = function (e) {
              if (_this.currentRow != this.id.substr(4)) {
                _this.UnSelectAll();
                this.className = "title-search-selected";
                _this.currentRow = this.id.substr(4);
              }
            };
            tbl.rows[i].onmouseout = function (e) {
              this.className = "";
              _this.currentRow = -1;
            };
          }
      }
    };

    this.onFocusLost = function () {
      setTimeout(() => {
        _this.RESULT.classList.add("hidden");
      }, 0);
    };

    this.onFocusGain = function () {
      if (_this.RESULT.innerHTML.length) {
        _this.ShowResult();
      }

      _this.onChange();
    };

    this.onKeyDown = function (e) {
      if (!e) e = window.event;
      if (!_this.RESULT.classList.contains("hidden")) {
        if (_this.onKeyPress(e.keyCode)) return BX.PreventDefault(e);
      }
    };

    this.adjustResultNode = function () {
      var pos, pos_input;
      var fixedParent = BX.findParent(_this.CONTAINER, BX.is_fixed);

      _this.RESULT.style.position = this.arParams.DROPDOWN_TYPE || "absolute";
      pos = BX.pos(_this.CONTAINER);

      pos_input = BX.pos(_this.INPUT);

      if (this.arParams.DROPDOWN_TYPE === "absolute") {
        pos.width = pos.right - pos.left;
        _this.RESULT.style.top = "100%";
        _this.RESULT.style.left = "0px";

        if (_this.INPUT.closest(".inline-search-block.with-close")) {
          _this.RESULT.style.width = pos_input.width + "px";
        } else {
          _this.RESULT.style.width = pos.width + "px";
        }
      }

      return pos;
    };

    this._onContainerLayoutChange = function () {
      if (!_this.RESULT.classList.contains("hidden") && _this.RESULT.innerHTML !== "") {
        _this.adjustResultNode();
      }
    };

    this.Init = function () {
      this.INPUT = document.getElementById(this.arParams.INPUT_ID);
      if (!this.INPUT) {
        return;
      }

      this.INPUT.search = this;

      this.CONTAINER = document.getElementById(this.arParams.CONTAINER_ID);
      BX.addCustomEvent(this.CONTAINER, "OnNodeLayoutChange", this._onContainerLayoutChange);

      this.RESULT = document.body.appendChild(document.createElement("DIV"));
      this.RESULT.className = `title-search-result theme-root hidden ${this.arParams.INPUT_ID}`;

      this.startText = this.oldValue = this.INPUT.value;
      BX.bind(this.INPUT, "focus", function (e) {
        _this.onFocusGain();
      });

      BX.bind(this.INPUT, "blur", function (e) {
        if (!$(e.relatedTarget).closest('.title-search-result').length) {
          setTimeout(function () {
            if (
              !$(_this.INPUT).closest("form").find(".dropdown-select.searchtype .dropdown-select__title.opened").length
            ) {
              _this.onFocusLost();
            }
          }, 100);
        }
      });

      if (BX.browser.IsSafari() || BX.browser.IsIE()) this.INPUT.onkeydown = this.onKeyDown;
      else this.INPUT.onkeypress = this.onKeyDown;

      BX.bind(this.INPUT, "bxchange", function (e) {
        _this.onChange();
      });

      if (this.arParams.WAIT_IMAGE) {
        this.WAIT = document.body.appendChild(document.createElement("DIV"));
        this.WAIT.style.backgroundImage = "url('" + this.arParams.WAIT_IMAGE + "')";
        this.WAIT.style.backgroundRepeat = "none";
        this.WAIT.classList.add("hidden");
        this.WAIT.style.position = this.arParams.DROPDOWN_TYPE || "absolute";
        this.WAIT.style.zIndex = "1100";
      }

      this.TYPE = this.CONTAINER
        ? this.CONTAINER.querySelector('.dropdown-select.searchtype input[name="type"]')
        : null;
      if (this.TYPE) {
        BX.bind(this.TYPE, "change", function () {
          _this.onChange();
        });
      }

      let searchForm = $(_this.INPUT).closest(".search");
      let clearSearch = searchForm.find(".btn-clear-search");
      BX.bind(clearSearch[0], "click", function (e) {
        setTimeout(function () {
          _this.onChange();
          _this.INPUT.focus();
          _this.RESULT.innerHTML = "";
        }, 0);
      });
    };

    BX.ready(function () {
      _this.Init();
    });
  }
}
