<?php
namespace Fcommerce\Admin\Controller\Extension\Bestprice\Analytics;

use Fcommerce\System\Library\SettingForm;

/**
 * Class Bestprice
 *
 * Settings, for each store
 */
class Bestprice extends \Fcommerce\System\Engine\Controller {
	private const ROUTE = 'extension/bestprice/analytics/bestprice';
	private const CODE = 'analytics_bestprice';

	/**
	 * @return array<string, array<string, array<string, mixed>>>
	 */
	private function tabs(): array {
		return [
			'general' => [
				'analytics_bestprice_status' => ['type' => 'switch'],
				'analytics_bestprice_key'    => ['type' => 'text', 'placeholder' => 'BP-XXXXXX-XXXXXXXXXX'],
				'analytics_bestprice_badge'  => ['type' => 'switch']
			]
		];
	}

	/**
	 * Index
	 *
	 * @return void
	 */
	public function index(): void {
		$this->load->language(self::ROUTE);

		$this->document->setTitle($this->language->get('heading_title'));

		$store_id = (int)($this->request->get['store_id'] ?? 0);
		$token = 'user_token=' . $this->session->data['user_token'];

		$data['breadcrumbs'] = [
			['text' => $this->language->get('text_home'), 'href' => $this->url->link('common/dashboard', $token)],
			['text' => $this->language->get('text_extension'), 'href' => $this->url->link('plugin/extension', $token . '&type=analytics')],
			['text' => $this->language->get('heading_title'), 'href' => $this->url->link(self::ROUTE, $token . '&store_id=' . $store_id)]
		];

		$this->load->model('setting/store');
		$this->load->model('setting/setting');

		$data['stores'] = array_merge([['store_id' => 0, 'name' => $this->config->get('config_name')]], $this->model_setting_store->getStores());
		$data['store_id'] = $store_id;
		$data['store_url'] = $this->url->link(self::ROUTE, $token . '&store_id=', true);

		$data['setting_tabs'] = SettingForm::build($this->language, $this->tabs(), $this->model_setting_setting->getSetting(self::CODE, $store_id), self::CODE . '_');

		$data['save'] = $this->url->link(self::ROUTE . '.save', $token . '&store_id=' . $store_id);
		$data['back'] = $this->url->link('plugin/extension', $token . '&type=analytics');

		$data['header'] = $this->load->controller('common/header');
		$data['column_left'] = $this->load->controller('common/column_left');
		$data['footer'] = $this->load->controller('common/footer');

		$this->response->setOutput($this->load->view(self::ROUTE, $data));
	}

	/**
	 * Save
	 *
	 * @return void
	 */
	public function save(): void {
		$this->load->language(self::ROUTE);
		$this->load->model('setting/setting');

		$store_id = (int)($this->request->get['store_id'] ?? 0);

		$json = [];

		if (!$this->user->hasPermission('modify', self::ROUTE)) {
			$json['error']['warning'] = $this->language->get('error_permission');
		}

		$values = SettingForm::values($this->tabs(), $this->request->post, $this->model_setting_setting->getSetting(self::CODE, $store_id));

		if (!isset($json['error']['warning']) && $values['analytics_bestprice_key'] !== '' && !preg_match('/^[\w-]{4,60}$/', $values['analytics_bestprice_key'])) {
			$json['error']['analytics_bestprice_key'] = $this->language->get('error_key');
		}

		if (!$json && $values['analytics_bestprice_status'] && $values['analytics_bestprice_key'] === '' && !$values['analytics_bestprice_badge']) {
			$json['error']['analytics_bestprice_key'] = $this->language->get('error_empty');
		}

		if (!$json) {
			$this->model_setting_setting->editSetting(self::CODE, $values, $store_id);

			$json['success'] = $this->language->get('text_success');
		} elseif (!isset($json['error']['warning'])) {
			$json['error']['warning'] = $this->language->get('error_warning');
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}
}
