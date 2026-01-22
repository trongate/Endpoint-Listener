<?php
class Endpoint_listener extends Trongate {

    /**
     * Display the endpoint_listener log.
     *
     * @return void
     */
    public function index(): void {
        $this->trongate_security->make_sure_allowed();
        $data['rows'] = $this->model->get_all();
        $this->view('display_records', $data);
    }

    /**
     * Record an inbound HTTP request.
     *
     * @return void
     */
    public function record(): void {
        block_url('endpoint_listener/record');

        $url = $this->model->build_request_url();

        if ($this->model->is_internal_request($url)) {
            return;
        }

        $headers = $this->model->extract_headers();
        $payload = $this->model->get_request_payload();

        $this->model->store_request($url, $headers, $payload);
    }

    /**
     * Remove all rows from the endpoint_listener table.
     *
     * @return void
     */
    public function clear(): void {
        $this->trongate_security->make_sure_allowed();
        $this->model->clear_all();
        redirect('endpoint_listener');
    }

}