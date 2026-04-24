# Build the fake libsteam_api shim for contract tests.
# Usage:
#   make -C tests/fixtures        # build
#   make -C tests/fixtures clean  # remove artefacts

UNAME := $(shell uname -s 2>/dev/null || echo Windows)

ifeq ($(UNAME),Linux)
  TARGET    = libsteam_api_fake.so
  CC_FLAGS  = -shared -fPIC -o $(TARGET)
else ifeq ($(UNAME),Darwin)
  TARGET    = libsteam_api_fake.dylib
  CC_FLAGS  = -shared -dynamiclib -o $(TARGET)
else
  # Windows — requires MinGW gcc
  TARGET    = steam_api_fake.dll
  CC_FLAGS  = -shared -Wl,--export-all-symbols -o $(TARGET)
endif

CC = gcc

.PHONY: all clean

all: $(TARGET)

$(TARGET): libsteam_fake.c
	$(CC) $(CC_FLAGS) $<

clean:
	rm -f libsteam_api_fake.so libsteam_api_fake.dylib steam_api_fake.dll
