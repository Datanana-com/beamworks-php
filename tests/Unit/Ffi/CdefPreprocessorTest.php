<?php

declare(strict_types=1);

use DatananaCom\BeamworksPhp\Ffi\CdefPreprocessor;

beforeEach(function () {
    $this->preprocessor = new CdefPreprocessor();
});

describe('CdefPreprocessor::process()', function () {
    it('strips single-line // comments', function () {
        $input = "int x; // this is a comment\nint y;";
        $result = $this->preprocessor->process($input);
        expect($result)->not->toContain('// this is a comment');
        expect($result)->toContain('int x;');
        expect($result)->toContain('int y;');
    });

    it('strips block comments', function () {
        $input = "/* this is\na block comment */\nint x;";
        $result = $this->preprocessor->process($input);
        expect($result)->not->toContain('block comment');
        expect($result)->toContain('int x;');
    });

    it('strips #include directives', function () {
        $input = "#include <steam_api.h>\nint x;";
        $result = $this->preprocessor->process($input);
        expect($result)->not->toContain('#include');
        expect($result)->toContain('int x;');
    });

    it('strips #pragma directives', function () {
        $input = "#pragma once\nint x;";
        $result = $this->preprocessor->process($input);
        expect($result)->not->toContain('#pragma');
        expect($result)->toContain('int x;');
    });

    it('strips #define macros', function () {
        $input = "#define S_API __declspec(dllexport)\nint x;";
        $result = $this->preprocessor->process($input);
        expect($result)->not->toContain('#define');
        expect($result)->toContain('int x;');
    });

    it('strips #ifndef / #endif preprocessor guards', function () {
        $input = "#ifndef STEAMAPI_H\n#define STEAMAPI_H\nint x;\n#endif";
        $result = $this->preprocessor->process($input);
        expect($result)->not->toContain('#ifndef');
        expect($result)->not->toContain('#endif');
        expect($result)->toContain('int x;');
    });

    it('strips S_API macro tokens', function () {
        $input = "S_API void SteamAPI_Shutdown(void);";
        $result = $this->preprocessor->process($input);
        expect($result)->not->toContain('S_API');
        expect($result)->toContain('SteamAPI_Shutdown');
    });

    it('strips S_CALLTYPE macro tokens', function () {
        $input = "void S_CALLTYPE SteamAPI_Shutdown(void);";
        $result = $this->preprocessor->process($input);
        expect($result)->not->toContain('S_CALLTYPE');
        expect($result)->toContain('SteamAPI_Shutdown');
    });

    it('preserves typedef struct bodies', function () {
        $input = "typedef struct Foo_t {\n    int m_nValue;\n} Foo_t;";
        $result = $this->preprocessor->process($input);
        expect($result)->toContain('typedef struct Foo_t');
        expect($result)->toContain('m_nValue');
        expect($result)->toContain('} Foo_t;');
    });

    it('handles CRLF line endings', function () {
        $input = "#include <foo.h>\r\nint x;";
        $result = $this->preprocessor->process($input);
        expect($result)->not->toContain('#include');
        expect($result)->toContain('int x;');
    });
});

describe('CdefPreprocessor::validate()', function () {
    it('returns empty array for clean cdef', function () {
        $clean = "typedef unsigned int uint32;\nvoid foo(uint32 x);";
        expect($this->preprocessor->validate($clean))->toBeEmpty();
    });

    it('detects class keyword', function () {
        $violations = $this->preprocessor->validate("class Foo {};");
        expect($violations)->toContain('C++ class keyword');
    });

    it('detects namespace keyword', function () {
        $violations = $this->preprocessor->validate("namespace Steam {}");
        expect($violations)->toContain('C++ namespace keyword');
    });

    it('detects #include directive', function () {
        $violations = $this->preprocessor->validate("#include <foo.h>");
        expect($violations)->toContain('#include directive');
    });

    it('detects extern C wrapper', function () {
        $violations = $this->preprocessor->validate('extern "C" { void foo(); }');
        expect($violations)->toContain('extern "C" wrapper');
    });
});
