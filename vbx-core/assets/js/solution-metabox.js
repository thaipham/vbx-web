(function () {
	function bindRepeater(root) {
		root.addEventListener("click", function (event) {
			var addBtn = event.target.closest("[data-vbx-add]");
			if (addBtn) {
				event.preventDefault();
				var list = root.querySelector("[data-vbx-list]");
				var template = root.querySelector("template");
				if (!list || !template) {
					return;
				}
				list.insertAdjacentHTML("beforeend", template.innerHTML);
				return;
			}

			var removeBtn = event.target.closest("[data-vbx-remove]");
			if (removeBtn) {
				event.preventDefault();
				var row = removeBtn.closest("[data-vbx-row]");
				if (row) {
					row.remove();
				}
			}
		});
	}

	document.addEventListener("DOMContentLoaded", function () {
		document.querySelectorAll("[data-vbx-repeater]").forEach(bindRepeater);
	});
})();
