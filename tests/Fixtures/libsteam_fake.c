/*
 * Fake libsteam_api shim for contract tests.
 *
 * Exports all flat Steam functions needed by the PHP wrappers with deterministic
 * return values. No real Steam client required. Compile with:
 *
 *   make -C tests/fixtures
 */

#include <stdint.h>
#include <string.h>

/* Fake self pointer — a non-null sentinel */
static int _fake_self = 42;

/* ------------------------------------------------------------------ Lifecycle */

int SteamAPI_InitFlat(char *pOutErrMsg)
{
    if (pOutErrMsg) memset(pOutErrMsg, 0, 1024);
    return 0; /* k_ESteamAPIInitResult_OK */
}

void SteamAPI_Shutdown(void) {}

uint8_t SteamAPI_RestartAppIfNecessary(unsigned int unOwnAppID)
{
    (void)unOwnAppID;
    return 0;
}

void SteamAPI_ManualDispatch_Init(void) {}

unsigned int SteamAPI_GetHSteamPipe(void) { return 1; }

void SteamAPI_ManualDispatch_RunFrame(unsigned int hSteamPipe) { (void)hSteamPipe; }

uint8_t SteamAPI_ManualDispatch_GetNextCallback(unsigned int hSteamPipe, void *pCallbackMsg)
{
    (void)hSteamPipe;
    (void)pCallbackMsg;
    return 0;
}

void SteamAPI_ManualDispatch_FreeLastCallback(unsigned int hSteamPipe) { (void)hSteamPipe; }

uint8_t SteamAPI_ManualDispatch_GetAPICallResult(
    unsigned int hSteamPipe,
    uint64_t hSteamAPICall,
    void *pCallback,
    int cubCallback,
    int iCallbackExpected,
    uint8_t *pbFailed)
{
    (void)hSteamPipe;
    (void)hSteamAPICall;
    (void)pCallback;
    (void)cubCallback;
    (void)iCallbackExpected;
    (void)pbFailed;
    return 0;
}

/* ---------------------------------------------------------- ISteamUser */

void *SteamAPI_SteamUser_v023(void) { return &_fake_self; }

unsigned int SteamAPI_ISteamUser_GetHSteamUser(void *self)
{
    (void)self;
    return 1;
}

uint8_t SteamAPI_ISteamUser_BLoggedOn(void *self)
{
    (void)self;
    return 1;
}

uint64_t SteamAPI_ISteamUser_GetSteamID(void *self)
{
    (void)self;
    return 76561198000000001ULL;
}

uint32_t SteamAPI_ISteamUser_GetAuthTicketForWebApi(void *self, const char *pchIdentity)
{
    (void)self;
    (void)pchIdentity;
    return 42;
}

/* ------------------------------------------------------- ISteamFriends */

void *SteamAPI_SteamFriends_v018(void) { return &_fake_self; }

const char *SteamAPI_ISteamFriends_GetPersonaName(void *self)
{
    (void)self;
    return "FakeUser";
}

const char *SteamAPI_ISteamFriends_GetFriendPersonaName(void *self, uint64_t steamIDFriend)
{
    (void)self;
    (void)steamIDFriend;
    return "FakeFriend";
}

int SteamAPI_ISteamFriends_GetFriendCount(void *self, int iFriendFlags)
{
    (void)self;
    (void)iFriendFlags;
    return 2;
}

uint64_t SteamAPI_ISteamFriends_GetFriendByIndex(void *self, int iFriend, int iFriendFlags)
{
    (void)self;
    (void)iFriendFlags;
    return 76561198000000002ULL + (uint64_t)iFriend;
}

/* ----------------------------------------------------- ISteamUserStats */

void *SteamAPI_SteamUserStats_v013(void) { return &_fake_self; }

uint8_t SteamAPI_ISteamUserStats_GetStatInt32(void *self, const char *pchName, int32_t *pData)
{
    (void)self;
    (void)pchName;
    if (pData) *pData = 42;
    return 1;
}

uint8_t SteamAPI_ISteamUserStats_GetStatFloat(void *self, const char *pchName, float *pData)
{
    (void)self;
    (void)pchName;
    if (pData) *pData = 3.14f;
    return 1;
}

uint8_t SteamAPI_ISteamUserStats_SetAchievement(void *self, const char *pchName)
{
    (void)self;
    (void)pchName;
    return 1;
}

uint8_t SteamAPI_ISteamUserStats_ClearAchievement(void *self, const char *pchName)
{
    (void)self;
    (void)pchName;
    return 1;
}

uint8_t SteamAPI_ISteamUserStats_GetAchievement(void *self, const char *pchName, uint8_t *pbAchieved)
{
    (void)self;
    (void)pchName;
    if (pbAchieved) *pbAchieved = 1;
    return 1;
}

uint8_t SteamAPI_ISteamUserStats_StoreStats(void *self)
{
    (void)self;
    return 1;
}

uint64_t SteamAPI_ISteamUserStats_RequestUserStats(void *self, uint64_t steamIDUser)
{
    (void)self;
    (void)steamIDUser;
    return 1ULL;
}
