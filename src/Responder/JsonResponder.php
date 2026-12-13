<?php
declare(strict_types=1);

namespace App\Responder;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Serializer\SerializerInterface;

final class JsonResponder
{
	public function __construct(private readonly SerializerInterface $serializer)
	{
	}

	public function render(
		object|array $data,
		int $status = Response::HTTP_OK
	): JsonResponse {
		return new JsonResponse(
			$this->serializer->serialize($data, "json"),
			$status,
			[],
			true
		);
	}
}
