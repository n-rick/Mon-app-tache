<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Http\Authenticator\AbstractLoginFormAuthenticator;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\CsrfTokenBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\RememberMeBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Authenticator\Passport\Credentials\PasswordCredentials;
use Symfony\Component\Security\Http\Authenticator\Passport\Passport;
use Symfony\Component\Security\Http\SecurityRequestAttributes;
use Symfony\Component\Security\Http\Util\TargetPathTrait;
use Doctrine\ORM\EntityManagerInterface;

class AppAuthenticator extends AbstractLoginFormAuthenticator
{
	use TargetPathTrait;

	public const LOGIN_ROUTE = "app_login";

	public function __construct(
		private UrlGeneratorInterface $urlGenerator,
		private \Doctrine\ORM\EntityManagerInterface $entityManager
	) {
	}

	public function authenticate(Request $request): Passport
	{
		// On récupère ce que l'utilisateur a tapé dans le formulaire
		$prenom = trim((string) $request->request->get("prenom", ""));
		$code = trim((string) $request->request->get("code", ""));

		$request
			->getSession()
			->set(SecurityRequestAttributes::LAST_USERNAME, $prenom);

		// 1. On cherche l'utilisateur en base de données
		$utilisateur = $this->entityManager
			->getRepository(\App\Entity\Utilisateur::class)
			->findOneBy(["prenom" => $prenom]);

		if (!$utilisateur) {
			throw new \Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException(
				"Prénom inconnu."
			);
		}

		// 2. Si c'est un enfant, on vérifie manuellement son code PIN
		if ($utilisateur->getRole() === \App\Enum\RoleEnum::ENFANT) {
			if (!password_verify($code, $utilisateur->getCodePin())) {
				throw new \Symfony\Component\Security\Core\Exception\CustomUserMessageAuthenticationException(
					"Code PIN incorrect."
				);
			}

			// Si le PIN est bon, on valide l'authentification manuellement
			return new \Symfony\Component\Security\Http\Authenticator\Passport\SelfValidatingPassport(
				new UserBadge($prenom),
				[
					new CsrfTokenBadge(
						"authenticate",
						$request->request->get("_csrf_token")
					),
					new RememberMeBadge(),
				]
			);
		}

		// 3. Si c'est un parent, on utilise le système classique de Symfony (mot de passe hashé)
		return new Passport(
			new UserBadge($prenom),
			new PasswordCredentials($code),
			[
				new CsrfTokenBadge(
					"authenticate",
					$request->request->get("_csrf_token")
				),
				new RememberMeBadge(),
			]
		);
	}

	public function onAuthenticationSuccess(
		Request $request,
		TokenInterface $token,
		string $firewallName
	): ?Response {
		/** @var \App\Entity\Utilisateur $user */
		$user = $token->getUser();

		// 1. Si c'est un enfant, on l'envoie TOUJOURS sur son calendrier, peu importe où il voulait aller
		if ($user->getRole() === \App\Enum\RoleEnum::ENFANT) {
			return new RedirectResponse(
				$this->urlGenerator->generate("app_enfant_calendrier")
			);
		}

		// 2. Pour les parents, on respecte la page où ils voulaient aller
		if (
			$targetPath = $this->getTargetPath($request->getSession(), $firewallName)
		) {
			return new RedirectResponse($targetPath);
		}

		// 3. Sinon, page d'accueil par défaut (pour les parents)
		return new RedirectResponse(
			$this->urlGenerator->generate("app_parent_dashboard")
		);
	}

	protected function getLoginUrl(Request $request): string
	{
		return $this->urlGenerator->generate(self::LOGIN_ROUTE);
	}
}
