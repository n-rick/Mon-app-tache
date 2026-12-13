<?php
declare(strict_types=1);

namespace App\Responder;

use Symfony\Component\HttpFoundation\Response;
use Twig\Environment;

final class HtmlResponder
{
	public function __construct(private readonly Environment $twig)
	{
	}

	public function render(
		string $template,
		array $data = [],
		int $status = Response::HTTP_OK
	): Response {
		return new Response($this->twig->render($template, $data), $status);
	}
}
