<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\EzineTemplate;
use App\Consts\StepMailConsts;

class TestMailEzine extends Mailable
{
    use Queueable, SerializesModels;


	public $ezineTemplate;
	public $links;
	public $user_key;
	public $ezine_id;
	public $terms_of_use_url;
	public $privacy_policy_url;
	public $provider_url;
	public $custom_body;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(EzineTemplate $ezineTemplate, $links)
    {
		$this->ezineTemplate = $ezineTemplate;
		$this->links = $links;
		$this->ezine_id = $this->ezineTemplate->id;
		$this->terms_of_use_url = StepMailConsts::URL_TERMS_OF_USE;
		$this->privacy_policy_url = StepMailConsts::URL_PRIVACY_POLICY;
		$this->provider_url = StepMailConsts::URL_PROVIDER;

		// テスト
		$this->user_key = '12345';
		$this->ezine_id = 0;

    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

		$html = $this->ezineTemplate->context;

        // 必要に応じてリンクの置換や加工も可能
		$counter = 1;
        foreach ($this->links as $link) {
            // 例: プレースホルダ {link_1} をURLに置換
            $html = str_replace("{link_{$counter}}", $link, $html);
            $counter++;
        }

		$this->custom_body = $html;

		return $this
		->subject($this->ezineTemplate->title)
		->view('emails.testezinemail_html')
		->text('emails.testezinemail');
    }
}
