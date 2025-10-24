class Geo {
	static setStore(event, sender) {
		const storeId = sender.dataset?.storeId;

		if (!storeId) {
			return;
		}

		BX.ajax.runComponentAction('axi:shop.select', 'setStore', {
			mode: 'class',
			data: {
				storeId: storeId
			}
		}).then(response => {
			if (response.status === 'success') {

				const list = sender.closest('.modal-shops__list');
				if (list) {
					list.querySelectorAll('.modal-shops__list__item').forEach(li => li.classList.remove('current'));
				}

				const li = sender.closest('.modal-shops__list__item');
				if (li) {
					li.classList.add('current');
				}

				location.reload();
			}
		}).catch(error => {
			console.error('Ошибка при выборе магазина:', error);
		});
	}
}

window.addEventListener("DOMContentLoaded", () => {
	window.Geo = Geo;
});
