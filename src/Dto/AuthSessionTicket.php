<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/**
 * A Steam auth session ticket (User::getAuthSessionTicket()) — the binary blob to
 * hand to a peer or dedicated server, plus its HAuthTicket handle.
 *
 * The bytes are filled synchronously, but the ticket is only proven usable once a
 * GetAuthSessionTicketResponse_t callback arrives on the pump — send it to your
 * backend only after that. Cancel the handle (User::cancelAuthTicket()) when the
 * session ends. $handle 0 = k_HAuthTicketInvalid.
 */
final readonly class AuthSessionTicket
{
    public function __construct(
        public int $handle,
        public string $ticket,
    ) {}

    public function isValid(): bool
    {
        return $this->handle !== 0;
    }
}
