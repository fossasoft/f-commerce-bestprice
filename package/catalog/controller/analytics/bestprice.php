<?php
namespace Fcommerce\Catalog\Controller\Extension\Bestprice\Analytics;
/**
 * Class Bestprice
 *
 * The code of BestPrice 360 and the badge. The shop keeps them back until the visitor accepts cookies.
 */
class Bestprice extends \Fcommerce\System\Engine\Controller {
	/**
	 * Index
	 *
	 * @return string
	 */
	public function index(): string {
		$data['config'] = [
			'key'   => (string)$this->config->get('analytics_bestprice_key'),
			'item'  => $this->config->get('feed_bestprice_item_id') ?: 'product_id',
			'order' => (object)$this->order()
		];

		$data['badge'] = (bool)$this->config->get('analytics_bestprice_badge');

		if ($data['config']['key'] === '' && !$data['badge']) {
			return '';
		}

		return $this->load->view('extension/bestprice/analytics/bestprice', $data);
	}

	/**
	 * What the page after an order has to add to the event
	 *
	 * @return array<string, mixed>
	 */
	private function order(): array {
		foreach ($this->document->getEvents() as $event) {
			if ($event['event'] == 'purchase') {
				$order_info = $this->db->query("SELECT `currency_value` FROM `" . DB_PREFIX . "order` WHERE `order_id` = '" . (int)$event['order_id'] . "'")->row;

				if (!$order_info) {
					break;
				}

				// Extra costs of a payment method are not part of the sale
				$fee = (float)$this->db->query("SELECT SUM(`value`) AS `fee` FROM `" . DB_PREFIX . "order_total` WHERE `order_id` = '" . (int)$event['order_id'] . "' AND `code` = 'payment_fee'")->row['fee'];

				return ['fee' => round($fee * (float)$order_info['currency_value'], 2)];
			}
		}

		return [];
	}
}
