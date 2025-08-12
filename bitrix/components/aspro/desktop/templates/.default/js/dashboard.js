class Dashboard {
    static _instance = null;
    #needActual = "N";
    #noAction = "N";

    constructor(id, params = {}) {
        if (Dashboard._instance) return Dashboard._instance;
        Dashboard._instance = this;

        this.id = id;
        this.params = params;

        this.init();
    }

    init() {
        this.grid = GridStack.init(this.params);

        this.params.initialColumns = this.grid.opts.column;

        this.requestWithColumns();

        /*
    const items = [
      {
        content: "my first widget",
      },
      {
        w: 3,
        content: "another longer widget!",
        maxW: 5,
        minW: 2,
      },
    ];
    this.grid.load(items);
    */

        this.bindEvents();
    }

    async requestWithColumns(force = false) {
        if (this.params.defaultColumns === this.params.initialColumns && !force)
            return;

        try {
            const data = await this.request({ reinit: "Y" });
            this.grid.el.classList.add("hidden");
            this.loadItems(data);
        } catch (e) {
            console.error(e);
        }
    }

    loadItems(items) {
        if (!items.GADGETS) return;

        this.preventAction();

        const preparedItems = this.prepareItemsFromConfig(items.GADGETS);
        this.grid.removeAll();
        this.grid.load(preparedItems);

        this.loadScriptFromItems(preparedItems);

        this.enableAction();

        this.grid.el.classList.remove("hidden");
        this.grid.el.classList.add("gs-loaded");
    }

    preventAction() {
        this.#noAction = "Y";
    }

    isActionPrevented() {
        return this.#noAction === "Y";
    }

    enableAction() {
        this.#noAction = "N";
    }

    prepareItemsFromConfig(items) {
        return Object.entries(items).reduce((acc, [key, item]) => {
            acc.push({
                id: key,
                ...item.USERDATA,
                content: item.CONTENT,
            });
            return acc;
        }, []);
    }

    loadScriptFromItems(items) {
        const scripts = items.reduce(
            (acc, item) => (
                acc.push(...BX.processHTML(item.content).SCRIPT), acc
            ),
            []
        );
        if (scripts.length) {
            BX.ajax.processScripts(scripts); //load script
        }
    }

    bindEvents() {
        this.grid
            .on("added removed change", async (e, items) => {
                if (!items || this.isActionPrevented()) return;

                const changedItems =
                    e.type === "change" ? this.grid.engine.nodes : items;
                const updateInfo = [];
                changedItems.forEach((item) => {
                    updateInfo.push(this.prepareItem(item));
                });

                const data = await this.action(e.type, updateInfo);
                this.postAction(e.type, data);

                this.preventActual();
            })
            .on("resizestart", (event, el) => {
                const node = el.gridstackNode;
                this.setPrevValueByType(node, "_prevresize", { ...node._orig });
            })
            .on("resizestop", (event, el) => {
                this.needChangeActionByType(el.gridstackNode, "_prevresize");
            })
            .on("dragstart", (event, el) => {
                const node = el.gridstackNode;
                this.setPrevValueByType(node, "_prevdrag", { ...node._orig });
            })
            .on("dragstop", (event, el) => {
                this.needChangeActionByType(el.gridstackNode, "_prevdrag");
            });
    }

    prepareItem(item) {
        const result = {
            gid: item.el.getAttribute("gs-id"),
            layout: {
                x: item.x,
                y: item.y,
                w: item.w,
                h: item.h,
                "max-w": item.maxW,
                "min-w": item.minW,
                "max-h": item.maxH,
                "min-h": item.minH,
            },
        };
        return result;
    }

    action(type, updateInfo) {
        if (!updateInfo.length) return;

        return this.request({
            action: type,
            items: JSON.stringify(updateInfo),
        });
    }

    request(data = {}) {
        const formData = new FormData();

        formData.append("gd_ajax", this.id);
        formData.append("type", "gadget");
        formData.append("save_gadget", "Y");
        formData.append("layout", "Y");
        formData.append("needActual", this.#needActual);
        formData.append("columns", this.grid.opts.column);

        for (let i in data) {
            formData.append(i, data[i]);
        }

        return fetch(this.params.url, {
            method: "POST",
            headers: {
                //   "Content-Type": "application/json",
                //   "Content-Type": "application/x-www-form-urlencoded",
            },
            body: formData,
        }).then((result) => result.json());
    }

    postAction(type, data) {
        if (!type) return;

        if (type === "change") {
            this.postActionChange(data);
        }
    }

    postActionChange(data) {
        if (data.reinit) {
            this.loadItems(data);
        }
    }

    preventActual() {
        this.#needActual = "N";
    }

    enableActual() {
        this.#needActual = "Y";
    }

    setPrevValueByType(ob, type, value) {
        ob[type] = value;
    }

    needChangeActionByType(ob, type) {
        if (this.isValuesChanged(ob, type)) {
            this.enableActual();
            this.action(type, [this.prepareItem(ob)]);
        }
    }

    isValuesChanged(ob, type) {
        if (ob[type]) {
            return Object.entries(ob[type]).some(
                ([key, value]) => value !== ob[key]
            );
        }
        return false;
    }

    static getInstance() {
        return Dashboard._instance;
    }

    removeWidget(node) {
        const el = node.closest(".grid-stack-item");
        el.remove();

        this.grid.removeWidget(el, false);

        // this.grid.compact(); // for fill empty fields
    }

    updateWidget(id, html) {
        const $item = document
            .querySelector(`[gs-id="${id}"]`)
            .querySelector(".bx-gadgets");

        this.request({
            actual: "Y",
            gid: id,
        }).then((result) => {
            const ob = BX.processHTML(result.CONTENT);

            $item.innerHTML = ob.HTML;

            BX.ajax.processScripts(ob.SCRIPT); //load script
            BX.load(ob.STYLE); //load css
        });
    }

    addWidget(id) {
        this.getWidgetInfoById(id).then((result) => {
            const layout = result.LAYOUT || {};
            const ob = BX.processHTML(result.CONTENT);

            this.grid.addWidget(
                Object.assign(
                    { content: ob.HTML, id: `${id}@${result.RND}` },
                    layout
                )
            );

            BX.ajax.processScripts(ob.SCRIPT); //load script
            BX.load(ob.STYLE); //load css
        });

        // this.grid.compact(); // for fill empty fields
    }

    getWidgetInfoById(id) {
        return this.request({
            info: "Y",
            gid: `${id}@`,
        });
    }
}
