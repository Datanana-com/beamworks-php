<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Api;

use DatananaCom\BeamworksPhp\Dto\AuthSessionTicket;
use DatananaCom\BeamworksPhp\Dto\AuthTicketHandle;
use DatananaCom\BeamworksPhp\Dto\SteamId;
use DatananaCom\BeamworksPhp\Ffi\SteamFFIInterface;

final class User
{
    private mixed $self; // void* interface pointer

    public function __construct(private readonly SteamFFIInterface $ffi)
    {
        $this->self = $this->ffi->call('SteamAPI_SteamUser_v023');
    }

    public function isLoggedOn(): bool
    {
        return $this->ffi->call('SteamAPI_ISteamUser_BLoggedOn', $this->self) !== 0;
    }

    public function getSteamId(): SteamId
    {
        $raw = $this->ffi->call('SteamAPI_ISteamUser_GetSteamID', $this->self);

        return SteamId::fromInt((int) $raw);
    }

    /**
     * Begin requesting an auth ticket for the Web API.
     * The ticket data arrives via GetAuthSessionTicketResponse_t callback.
     * Returns the handle — use with SteamClient pump to await the callback.
     */
    public function getAuthTicketForWebApi(string $identity = ''): AuthTicketHandle
    {
        $handle = $this->ffi->call(
            'SteamAPI_ISteamUser_GetAuthTicketForWebApi',
            $this->self,
            $identity,
        );

        return new AuthTicketHandle((int) $handle);
    }

    /**
     * Generate a binary auth session ticket for authenticating to a peer or
     * dedicated server. The bytes are filled synchronously but are only usable
     * once a GetAuthSessionTicketResponse_t callback confirms them; cancel the
     * returned handle (cancelAuthTicket) when the session ends.
     */
    public function getAuthSessionTicket(): AuthSessionTicket
    {
        // 1024 is the documented max Steam auth ticket size.
        $buffer = $this->ffi->newCdata('char[1024]');
        $sizeOut = $this->ffi->newCdata('uint32_t');

        $handle = (int) $this->ffi->call(
            'SteamAPI_ISteamUser_GetAuthSessionTicket',
            $this->self,
            $buffer, // void* ticket buffer (char[] decays to a pointer)
            1024,
            $this->ffi->addr($sizeOut),
            null,    // no specific SteamNetworkingIdentity
        );

        $size = (int) $sizeOut->cdata;
        $ticket = $size > 0 ? $this->ffi->readBytes($buffer, $size) : '';

        return new AuthSessionTicket($handle, $ticket);
    }

    /**
     * Cancel an auth ticket (from getAuthSessionTicket or getAuthTicketForWebApi)
     * when the authenticated session ends.
     */
    public function cancelAuthTicket(int $authTicketHandle): void
    {
        $this->ffi->call('SteamAPI_ISteamUser_CancelAuthTicket', $this->self, $authTicketHandle);
    }
}
