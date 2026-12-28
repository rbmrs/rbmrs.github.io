// Updates the free shipping note when the cart block changes.
(function () {
	var store = window.wc && window.wc.wcBlocksData && window.wc.wcBlocksData.cartStore;
	if (!store) return;
	var last = null;
	wp.data.subscribe(function () {
		var box = document.querySelector('.tm-ship');
		var totals = wp.data.select(store).getCartTotals();
		if (!box || !totals || totals.total_items === last) return;
		last = totals.total_items;
		var spent = Number(totals.total_items) / Math.pow(10, totals.currency_minor_unit);
		var left = tidemarkCart.free - spent;
		box.querySelector('p').textContent = left > 0
			? 'Spend ' + totals.currency_prefix + left.toFixed(2) + ' more and shipping is free.'
			: 'Your order ships free.';
		box.querySelector('progress').value = Math.min(spent, tidemarkCart.free);
	});
})();
