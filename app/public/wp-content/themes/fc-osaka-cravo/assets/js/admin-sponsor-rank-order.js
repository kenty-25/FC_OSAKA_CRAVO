(function ($) {
	'use strict';

	$(function () {
		const $rows = $('#the-list');
		if (!$rows.length || typeof fcCravoSponsorRankOrder === 'undefined') {
			return;
		}

		const $status = $('<p class="description" aria-live="polite"></p>');
		$rows.closest('table').before($status);

		function getOrder() {
			return $rows.children('tr').map(function () {
				const match = this.id.match(/^tag-(\d+)$/);
				return match ? Number(match[1]) : null;
			}).get().filter(Boolean);
		}

		function setPositions() {
			const $items = $rows.children('tr');
			$items.each(function (index) {
				$(this).find('.fc-cravo-rank-position').text(index + 1);
				$(this).find('.fc-cravo-rank-move-up').prop('disabled', index === 0);
				$(this).find('.fc-cravo-rank-move-down').prop('disabled', index === $items.length - 1);
				$(this).find('.fc-cravo-rank-order-handle').prop('disabled', false);
			});
		}

		function restoreOrder(order) {
			const rowsById = {};
			$rows.children('tr').each(function () {
				rowsById[this.id] = this;
			});
			order.forEach(function (termId) {
				const row = rowsById['tag-' + termId];
				if (row) {
					$rows.append(row);
				}
			});
			setPositions();
		}

		let savedOrder = getOrder();
		let isSaving = false;

		function saveOrder() {
			const order = getOrder();
			if (isSaving || order.join(',') === savedOrder.join(',')) {
				return;
			}

			isSaving = true;
			$rows.sortable('option', 'disabled', true);
			$rows.find('.fc-cravo-rank-order-actions button').prop('disabled', true);
			$status.text(fcCravoSponsorRankOrder.saving);

			$.ajax({
				url: ajaxurl,
				method: 'POST',
				dataType: 'json',
				data: {
					action: 'fc_cravo_save_sponsor_rank_order',
					nonce: fcCravoSponsorRankOrder.nonce,
					rank_ids: order,
				},
			}).done(function (response) {
				if (!response || !response.success) {
					restoreOrder(savedOrder);
					$status.text((response && response.data && response.data.message) || fcCravoSponsorRankOrder.failed);
					return;
				}

				savedOrder = order;
				$status.text(fcCravoSponsorRankOrder.saved);
			}).fail(function (xhr) {
				restoreOrder(savedOrder);
				const message = xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message;
				$status.text(message || fcCravoSponsorRankOrder.failed);
			}).always(function () {
				isSaving = false;
				$rows.sortable('option', 'disabled', false);
				setPositions();
			});
		}

		$rows.sortable({
			axis: 'y',
			handle: '.fc-cravo-rank-order-handle',
			items: '> tr',
			helper: function (event, row) {
				row.children().each(function () {
					$(this).width($(this).width());
				});
				return row;
			},
			update: saveOrder,
		});

		$rows.on('click', '.fc-cravo-rank-move-up', function () {
			const $row = $(this).closest('tr');
			$row.prev('tr').before($row);
			setPositions();
			saveOrder();
		});

		$rows.on('click', '.fc-cravo-rank-move-down', function () {
			const $row = $(this).closest('tr');
			$row.next('tr').after($row);
			setPositions();
			saveOrder();
		});

		setPositions();
	});
})(jQuery);
