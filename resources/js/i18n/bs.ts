/**
 * All UI copy, Bosnian (ijekavica, Latin script). Strings that come from the
 * prototype are verbatim; do not reword them.
 */
export const bs = {
    appName: 'Ročište',

    landing: {
        metaTitle: 'Rokovnik i knjiga pošte za advokate',
        metaDescription:
            'Digitalni rokovnik, knjiga pošte i kalendar ročišta za advokatske kancelarije u BiH. Svaki rok je vezan uz sudsko pismeno i aktivan tek kad ga advokat potvrdi.',
        ogImageAlt:
            'Ročište — rokovnik, knjiga pošte i troškovnik za advokatske kancelarije u BiH',
        nav: {
            flow: 'Tok',
            oversight: 'Nadzor',
            pilot: 'Početak',
            pricing: 'Cijene',
            login: 'Prijava',
            openApp: 'Otvori aplikaciju',
            cta: 'Registrujte se',
            sections: 'Odjeljci stranice',
            register: 'Registracija',
        },
        hero: {
            kicker: 'Asistent za advokatsku kancelariju',
            title: 'Od primljene pošte do potvrđenog roka. Na jednom mjestu.',
            lead: 'Knjiga pošte, rokovnik, kalendar i nacrt troškovnika za vašu kancelariju. Svaki rok je vezan uz sudsko pismeno iz kojeg je nastao i postaje aktivan tek kada ga advokat potvrdi.',
            cta: 'Registrujte se →',
            pricing: 'Pogledaj cijene',
            ctaNote: '14,99 € mjesečno · sve funkcije u jednom paketu.',
            register: 'Otvorite račun za svoju kancelariju ›',
            tableCase: 'Predmet 65 0 P 084512 25 P',
            tableFictional: 'primjer',
            rows: [
                {
                    time: '08:12',
                    text: 'Fotografisano rješenje suda',
                    tag: 'Izvor',
                    tone: 'recorded',
                },
                {
                    time: '08:13',
                    text: 'Upisan rok: 26.11.2026.',
                    tag: 'Predloženo',
                    tone: 'proposed',
                },
                {
                    time: '08:15',
                    text: 'Rok upisan u rokovnik, podsjetnici postavljeni',
                    tag: 'Potvrdio advokat',
                    tone: 'confirmed',
                },
            ],
        },
        flow: {
            kicker: 'Tok na jednom primjeru',
            title: 'Jedan dokument postaje radnja kojoj se može ući u trag.',
            steps: [
                {
                    meta: '01 · 11.11. 08:12',
                    title: 'Dokument',
                    text: 'Rješenje suda od 06.11.2026. fotografisano telefonom.',
                    chips: [{ label: 'Izvor', status: 'recorded' }],
                },
                {
                    meta: '02 · 11.11. 08:13',
                    title: 'Knjiga pošte',
                    text: 'Unos U-2026/041 s automatskim brojem: sud, broj predmeta, vrsta, datum prijema. Fotografija ostaje uz unos.',
                    chips: [{ label: 'Potvrdio advokat', status: 'confirmed' }],
                },
                {
                    meta: '03 · 11.11. 08:15',
                    title: 'Rok',
                    quote: '„…u roku od 15 dana od dana prijema…“',
                    text: 'Advokat upiše pravilo i broj dana, a aplikacija izračuna posljednji dan: 26.11.2026.',
                    chips: [
                        { label: 'Predloženo', status: 'proposed' },
                        { label: '→ Potvrdio advokat', status: 'confirmed' },
                    ],
                },
                {
                    meta: '04 · 23.11. i 25.11.',
                    title: 'Podsjetnik',
                    text: 'Rok se javlja u jutarnjem pregledu tri dana i dan prije isteka.',
                    chips: [{ label: 'Postavio advokat', status: 'confirmed' }],
                },
                {
                    meta: '05 · 11.11. 11:52',
                    title: 'Radnja',
                    text: 'Podnesak predat na pisarnici, s dokazom o predaji i podsjetnikom za provjeru.',
                    chips: [{ label: 'Evidentirano', status: 'recorded' }],
                },
                {
                    meta: '06 · u predmetu',
                    title: 'Troškovnik',
                    text: 'Evidentirane radnje čekaju kao stavke nacrta. Advokat mijenja i odobrava svaku.',
                    chips: [{ label: 'Nacrt za pregled', status: 'proposed' }],
                },
            ],
        },
        benefits: {
            title: 'Šta mala kancelarija dobija',
            items: [
                {
                    title: 'Manje ručnog unosa',
                    text: 'Podatak se unosi jednom i koristi se u knjizi pošte, rokovniku i troškovniku.',
                },
                {
                    title: 'Rokovi na vidiku',
                    text: 'Jutarnji pregled pokazuje današnja ročišta i rokove koji ističu u naredna tri dana.',
                },
                {
                    title: 'Trag svake radnje',
                    text: 'Svaki unos vodi nazad na izvorni dokument, a značajne izmjene ostaju u dnevniku.',
                },
                {
                    title: 'Lakša priprema troškova',
                    text: 'Radnje se bilježe kad se dogode, pa se troškovnik ne rekonstruiše na kraju postupka.',
                },
            ],
        },
        oversight: {
            kicker: 'Povjerenje i nadzor',
            title: 'Pitanja koja ćete prvo postaviti.',
            lead: 'Kako Ročište čuva podatke kancelarije i ko do njih može doći.',
            items: [
                {
                    question: 'Gdje se podaci čuvaju?',
                    answer: 'U bazi podataka aplikacije Ročište i u zaštićenoj pohrani dokumenata. Dokumenti nisu dostupni preko javnih linkova — otvara ih samo prijavljeni korisnik kancelarije.',
                },
                {
                    question: 'Ko ima pristup?',
                    answer: 'Samo korisnici vaše kancelarije. Svaki upit je ograničen na podatke kancelarije; korisnik druge kancelarije ne može vidjeti vaše predmete ni dokumente.',
                },
                {
                    question:
                        'Koriste li se dokumenti stranaka za treniranje modela?',
                    answer: 'Ne. Ročište ne šalje dokumente ni snimke nijednom vanjskom servisu za umjetnu inteligenciju, prepoznavanje teksta ili govora.',
                },
                {
                    question: 'Kako se bilježe izmjene?',
                    answer: 'Dnevnik u svakom predmetu pokazuje ko je i kada potvrdio ili izmijenio rok, unos ili stavku, sa starom i novom vrijednošću.',
                },
                {
                    question: 'Kako se podaci mogu izvesti?',
                    answer: 'Nacrt troškovnika izvozi se u PDF. Potpuno preuzimanje svih podataka kancelarije dogovara se na zahtjev.',
                },
            ],
            closing:
                'Svaki prijedlog aplikacije ostaje prijedlog. Rok, unos i stavka troškovnika vrijede tek kada ih advokat potvrdi.',
        },
        pilot: {
            kicker: 'Početak',
            title: 'Prvi mjesec u kancelariji.',
            lead: 'Rokovnik, knjiga pošte, podsjetnici i nacrt troškovnika. Postojeći rokovnik možete voditi paralelno dok se ne uhodate.',
            weeks: [
                {
                    when: 'Prije početka',
                    text: 'Otvaranje računa za kancelariju i dogovor o izvozu podataka.',
                },
                {
                    when: '1. sedmica',
                    text: 'Unos tekućih predmeta i zatečenih rokova.',
                },
                {
                    when: '2. i 3. sedmica',
                    text: 'Svakodnevni rad: fotografisanje pošte, potvrđivanje rokova, evidentiranje podnesaka.',
                },
                {
                    when: '4. sedmica',
                    text: 'Zajednički pregled: šta je uštedjelo vrijeme, a šta treba doraditi.',
                },
            ],
        },
        pricing: {
            kicker: 'Cijene',
            title: 'Jedan paket sa svim funkcijama.',
            lead: 'Jedna cijena za sve što aplikacija radi.',
            plan: 'Ročište',
            badge: 'Sve funkcije',
            price: '14,99 €',
            period: 'mjesečno',
            cta: 'Registrujte se →',
            includedTitle: 'Šta je uključeno',
            included: [
                'Rokovnik s podsjetnicima u jutarnjem pregledu',
                'Knjiga ulazne i izlazne pošte s automatskim brojevima',
                'Kalendar ročišta, rokova i podsjetnika',
                'Svaki rok povezan s izvornim dokumentom i pravilom po kojem je izračunat',
                'Nacrt troškovnika s izvozom u PDF',
                'Hronologija predmeta i dnevnik svih izmjena',
                'Pristup iz pretraživača na računaru i telefonu',
                'Podaci vidljivi samo korisnicima vaše kancelarije',
                'Šifrovana veza (SSL/TLS)',
            ],
            notTitle: 'Šta aplikacija ne radi',
            not: [
                'Ne šalje ništa sudovima, strankama ni trećim licima.',
                'Ne šalje dokumente vanjskim servisima za umjetnu inteligenciju.',
                'Ne određuje rokove umjesto advokata: svaki rok potvrđuje advokat.',
            ],
        },
        later: {
            title: 'Kasnije, ne sada',
            text: 'Obračun sudskih taksi · fakture i uplate · obavijesti strankama · rokovi zastare · provjera sukoba interesa · raspodjela zadataka u timu · predlošci dokumenata prilagođeni stilu pisanja. Ništa od ovoga još nije dio aplikacije.',
        },
        footer: {
            text: 'Ročište je aplikacija za advokatske kancelarije u Bosni i Hercegovini. Advokatska komora je nije odobrila niti podržala. Predmet, stranke i iznosi u primjerima na ovoj stranici su izmišljeni.',
            cta: 'Registrujte se →',
        },
        phoneLabel: 'Primjer ekrana „Danas“ u aplikaciji',
    },

    trial: {
        daysLeft: (n: number) =>
            n === 1
                ? 'Probni period: zadnji dan'
                : `Probni period: još ${n} ${n % 10 === 1 && n % 100 !== 11 ? 'dan' : 'dana'}`,
        title: 'Probni period je istekao',
        text: 'Vaši predmeti, pošta i rokovi su sačuvani. Bit će dostupni čim se pristup produži.',
        endedOn: (date: string) =>
            `Posljednji dan probnog perioda bio je ${date}`,
        logout: 'Odjavi se',
    },

    today: {
        addReminder: 'Novi podsjetnik',
        allReminders: 'Svi podsjetnici ›',
        title: 'Danas',
        briefing: 'Jutarnji pregled',
        groups: {
            hearings: 'Ročišta danas',
            deadlines: 'Rokovi u naredna tri dana',
            court: 'Provjeriti u sudu',
            review: 'Čeka vaš pregled',
            tomorrow: 'Sutra',
        },
        noDeadlines: 'Nema rokova u naredna tri dana.',
        quickInput: 'Brzi unos',
        capture: 'Fotografiši',
        upload: 'Učitaj dokument',
        dictate: 'Diktiraj',
        submission: 'Podnesak',
        settings: 'Postavke',
        startTitle: 'Dobro došli u Ročište',
        startText:
            'Otvorite prvi predmet. Zatim u njega možete evidentirati primljenu poštu, upisivati rokove i bilježiti predate podneske.',
        startCta: 'Otvori prvi predmet',
    },

    matters: {
        title: 'Predmeti',
        next: 'Naredno:',
        costs: 'Troškovnik:',
        demoNote: 'U demu je prikazan jedan izmišljen predmet.',
        back: '‹ Predmeti',
        costButton: 'Troškovnik',
        tabs: {
            timeline: 'Hronologija',
            costs: 'Troškovnik',
            audit: 'Izmjene',
        },
        upcoming: 'Predstoji',
        recorded: 'Evidentirano',
        auditIntro: 'Dnevnik značajnih izmjena u predmetu.',
        empty: 'Nema unosa.',
        emptyMatter:
            'Predmet je otvoren. Dodajte rok ili evidentirajte primljenu poštu i podneske — pojavit će se ovdje.',
        create: 'Novi predmet',
        emptyList:
            'Još nema predmeta. Otvorite prvi predmet da biste mogli evidentirati poštu i rokove.',
        addDeadline: 'Dodaj rok',
        addHearing: 'Zakaži ročište',
        addReminder: 'Podsjetnik',
    },

    register: {
        title: 'Registracija kancelarije',
        description:
            'Otvorite račun za svoju advokatsku kancelariju. Podaci kancelarije vidljivi su samo vašim korisnicima.',
        officeName: 'Naziv kancelarije',
        officePlaceholder: 'npr. Advokatska kancelarija Hadžić',
        titleLabel: 'Titula',
        name: 'Ime i prezime',
        email: 'E-mail',
        password: 'Lozinka',
        confirm: 'Ponovite lozinku',
        submit: 'Otvori račun',
        haveAccount: 'Već imate račun?',
        login: 'Prijavite se',
    },

    newMatter: {
        title: 'Novi predmet',
        caseNumber: 'Broj predmeta',
        caseNumberPlaceholder: 'npr. 65 0 P 123456 26 P',
        name: 'Naziv predmeta',
        namePlaceholder: 'npr. Begić protiv Primjer d.o.o.',
        subject: 'Vrsta spora',
        subjectPlaceholder: 'npr. Radi naknade štete',
        court: 'Sud',
        courtPlaceholder: 'npr. Općinski sud u Sarajevu',
        side: 'Zastupamo',
        sidePlaceholder: 'npr. tužioca',
        client: 'Stranka',
        jurisdiction: 'Nadležnost',
        submit: 'Otvori predmet',
    },

    newDeadline: {
        title: 'Novi rok',
        intro: 'Rok se unosi kao prijedlog. Aktivan je tek kada potvrdite pravilo, početak i posljednji dan.',
        fromEntry: (number: string, type: string) =>
            `Iz unosa ${number} · ${type}`,
        name: 'Naziv roka',
        namePlaceholder: 'npr. Izjašnjenje na nalaz vještaka',
        rule: 'Pravilo (unosi advokat)',
        rulePlaceholder: 'npr. Rok određen u rješenju: 15 dana od dana prijema',
        days: 'Broj dana (neobavezno)',
        start: 'Početak (datum prijema)',
        due: 'Posljednji dan roka',
        computed:
            'Izračunato kao početak + broj dana; dan prijema se ne računa. Praznici i neradni dani nisu provjereni.',
        quote: 'Navod iz dokumenta (neobavezno)',
        submit: 'Nastavi na potvrdu roka',
        skip: 'Preskoči — bez roka',
    },

    document: {
        fictional: 'DEMO — izmišljen dokument',
        openFile: 'Otvori originalnu datoteku ›',
    },

    mail: {
        title: 'Knjiga pošte',
        incoming: 'Ulazna',
        outgoing: 'Izlazna',
        captureIncoming: 'Fotografiši primljeni dokument',
        uploadIncoming: 'Učitaj primljeni dokument',
        recordOutgoing: 'Evidentiraj izlazni podnesak',
        older: 'Prikaži starije unose',
        empty: 'Nema unosa.',
    },

    capture: {
        cancel: 'Odustani',
        heading: 'Primljeni dokument',
        hint: 'Poravnajte dokument unutar okvira. U demu se koristi pripremljeni izmišljeni dokument.',
        hintReal: 'Poravnajte dokument unutar okvira ili odaberite PDF.',
        shutter: 'Fotografiši',
        reading: 'Čitam dokument…',
        fictional: 'DEMO — izmišljen dokument',
        uploadTitle: 'Učitaj primljeni dokument',
        drop: 'Prevucite fotografiju ili PDF ovdje',
        dropActive: 'Pustite datoteku',
        or: 'ili',
        choose: 'Odaberi datoteku',
        formats: 'JPG, PNG, HEIC ili PDF, najviše 20 MB.',
        uploadHint:
            'Dokument se čuva u zaštićenoj pohrani kancelarije. Nakon učitavanja pregledate unos u knjigu pošte — ništa se ne aktivira bez vaše potvrde.',
    },

    review: {
        title: 'Pregled unosa',
        step: '1/2',
        source: 'Izvorni dokument',
        sourceHint: 'Označeni dijelovi su izvor za polja ispod.',
        heading: 'Unos u knjigu pošte',
        incoming: 'ulazna pošta',
        court: 'Sud',
        caseNumber: 'Broj predmeta',
        docType: 'Vrsta dokumenta',
        documentDate: 'Datum dokumenta',
        receivedOn: 'Datum prijema',
        receivedAssumed:
            'Pretpostavljen današnji datum — provjerite s dostavnicom.',
        quotes: 'Izdvojeni navodi iz dokumenta',
        save: 'Potvrdi i sačuvaj u knjigu pošte',
        noReading:
            'Automatsko čitanje dokumenta nije uključeno. Unesite polja prema učitanom dokumentu.',
        original: 'Učitani dokument',
        openOriginal: 'Otvori original ›',
    },

    calendar: {
        prev: 'Prethodni mjesec',
        next: 'Naredni mjesec',
        weekdays: ['pon', 'uto', 'sri', 'čet', 'pet', 'sub', 'ned'],
        legend: {
            event: 'ročište, sastanak',
            deadline: 'potvrđen rok',
            proposed: 'prijedlog',
            reminder: 'podsjetnik',
        },
        empty: 'Nema unosa za ovaj dan.',
    },

    deadline: {
        title: 'Prijedlog roka',
        step: '2/2',
        banner: 'Predloženo — rok nije aktivan.',
        bannerText:
            'U rokovnik ulazi tek kada potvrdite pravilo, početak i posljednji dan.',
        confirmedBanner: 'Rok je aktivan.',
        confirmedBannerText:
            'Ponovna potvrda s novim datumom zamjenjuje ranije podsjetnike.',
        source: 'Izvor',
        rule: '1 · Pravilo',
        ruleAck: 'Pravilo i nadležnost su tačni',
        start: '2 · Početak (datum prijema)',
        startHint: 'Iz knjige pošte. Prvi dan roka je naredni dan.',
        startAck: 'Datum početka je tačan',
        due: '3 · Posljednji dan roka',
        dueAck: 'Posljednji dan je tačan',
        dueComputed: (weekday: string, days: number) =>
            `${weekday} · ${days}. dan od početka`,
        dueManual: (weekday: string, days: number, proposed: number) =>
            `${weekday} · izmijenjeno ručno (${days}. dan od početka; prijedlog je bio ${proposed}.)`,
        assumptions: 'Pretpostavke obračuna — provjerite',
        assumptionList: [
            'Dan prijema se ne računa.',
            'Nije provjereno pada li posljednji dan na praznik ili neradni dan.',
            'Aplikacija ne ocjenjuje vrstu roka ni posljedice propuštanja.',
        ],
        reminders: 'Podsjetnici',
        remind3: (date: string) => `3 dana prije · ${date}`,
        remind1: (date: string) => `1 dan prije · ${date}`,
        remind0: (date: string) => `Na dan isteka · ${date}`,
        confirm: (date: string) => `Potvrdi rok ${date}`,
        needsChecks: (n: number) => `Označite sve tri provjere (${n}/3)`,
        needsChecksToast:
            'Rok se ne može potvrditi dok ne označite pravilo, početak i posljednji dan.',
        invalidDue: 'Posljednji dan roka nije ispravan datum.',
        later: 'Ne sada — ostavi kao prijedlog',
        laterToast: 'Prijedlog ostaje na čekanju. Rok nije aktivan.',
    },

    dictation: {
        title: 'Bilješka s ročišta',
        idle: 'Dodirnite i diktirajte',
        idleHint:
            'Recite šta se desilo na ročištu, novi termin i šta je sud naložio.',
        recording: (time: string) => `Snimam… ${time}`,
        recordingHint:
            'Dodirnite ponovo da završite. U demu se koristi pripremljen diktat.',
        recordingHintReal: 'Dodirnite ponovo da završite.',
        processing: 'Obrađujem snimak…',
        micLabel: 'Diktiraj',
        noMic: 'Mikrofon nije dostupan. Dozvolite pristup mikrofonu u pregledniku.',
        useFixture: 'Nastavi s pripremljenim diktatom',
        noHearing: 'Danas nema ročišta za koje se bilježi bilješka.',
        unavailable:
            'Diktiranje će biti dostupno kada kancelarija odabere servis za prepoznavanje govora.',
        transcript: 'Transkript · izvor prijedloga',
        eventCard: 'Događaj u kalendaru',
        eventTitle: (title: string) =>
            `Ročište — ${title.charAt(0).toLowerCase()}${title.slice(1)}`,
        date: 'Datum',
        time: 'Vrijeme',
        roomUnclear: (options: string[]) =>
            `Sudnica nije jasna u snimku: ${options.join(' ili ')}? Odaberite.`,
        roomChecked: (room: string) => `Sudnica ${room} — provjerio advokat.`,
        roomFirst: (options: string[]) =>
            `Prvo provjerite sudnicu: ${options.join(' ili ')}?`,
        room: (room: string) => `Sudnica ${room}`,
        deadlineCard: 'Rok',
        deadlineSource: (highlight: string, start: string) =>
            `Izvor: „${highlight}“ · početak ${start} (dan ročišta, ne računa se)`,
        dueLabel: 'Posljednji dan roka',
        noteCard: 'Bilješka u predmetu',
        confirm: 'Potvrdi',
        confirmed: 'Potvrđeno ✓ — vrati na pregled',
        reviewDeadline: 'Pregledaj i potvrdi rok ›',
        costHint: (date: string) =>
            `U nacrt troškovnika dodaje se prijedlog stavke „Zastupanje na ročištu ${date}“`,
        save: (n: number) => `Sačuvaj · potvrđeno ${n} od 3`,
        saveHint: 'Nepotvrđeno ostaje kao prijedlog i nije aktivno.',
        savedHint:
            'Bilješka je sačuvana. Nepotvrđeni prijedlozi čekaju vaš pregled.',
    },

    submission: {
        title: 'Izlazni podnesak',
        matter: 'Predmet',
        noMatters:
            'Podnesak se evidentira u predmetu. Otvorite prvi predmet, pa se vratite ovdje.',
        createMatter: 'Otvori predmet',
        docType: 'Vrsta podneska',
        docTypePlaceholder: 'npr. Podnesak — dostava adrese svjedoka',
        sentOn: 'Datum predaje',
        method: 'Način predaje',
        proof: 'Dokaz o predaji',
        proofEmpty: 'Fotografiši prijemni štambilj',
        proofEmptySub: 'Ili potvrdu o predaji pošiljke',
        proofUpload: 'Učitaj dokaz o predaji',
        proofUploadSub:
            'Fotografija prijemnog štambilja ili PDF potvrde o predaji',
        proofAttached: 'Dokaz priložen',
        proofThumb: (date: string) => `PRIM. ${date}`,
        fulfils: (date: string) => `Ovim podneskom ispunjen je rok ${date}`,
        reminder: 'Podsjetnik za provjeru',
        weekendNote: (date: string, weekday: string) =>
            `Deset dana od ${date} pada u ${weekday}. Odaberite dan:`,
        reminderOn: (date: string) => `Podsjetnik se javlja ${date}`,
        save: 'Sačuvaj i postavi podsjetnik',
    },

    costs: {
        title: 'Nacrt troškovnika',
        chipDraft: 'Nacrt · čeka pregled',
        chipApproved: 'Nacrt odobrio advokat',
        demoNotice: 'Svi iznosi su',
        demoNoticeBold: 'demo podaci',
        demoNoticeEnd:
            '. Nisu preuzeti iz važeće tarife i nemaju pravnu snagu.',
        notice: 'Iznose unosi ili potvrđuje advokat. Aplikacija ne sadrži tarife i ne računa iznose.',
        jurisdiction: 'Nadležnost',
        tariff: 'Izvor i verzija tarife (unosi advokat)',
        tariffPlaceholder: 'Naziv tarife i broj službenog glasila',
        tariffNoteDemo:
            'Demo ne sadrži važeće tarife. Promjena nadležnosti ne preračunava demo iznose.',
        tariffNote:
            'Aplikacija ne sadrži tarife. Promjena nadležnosti ne preračunava iznose.',
        suffixDemo: 'KM · demo',
        suffix: 'KM',
        confirm: 'Potvrdi',
        revert: 'Vrati',
        remove: 'Ukloni stavku',
        totalDemo: 'Ukupno (demo iznosi)',
        total: 'Ukupno',
        approve: 'Odobri nacrt',
        approved: 'Nacrt odobren ✓',
        confirmFirst: (pending: string) =>
            `Prvo potvrdite sve stavke (${pending})`,
        confirmAllToast:
            'Nacrt se može odobriti tek kada pregledate i potvrdite svaku stavku.',
        tariffToast: 'Unesite izvor i verziju tarife.',
        amountToast: 'Unesite iznos prije potvrde stavke.',
        export: 'Izvezi nacrt (PDF)',
        nothingSent:
            'Ništa se ne šalje sudu ni stranci. Nacrt služi samo za pregled advokata.',
        empty: 'Nacrt još nema stavki.',
    },

    demo: {
        title: 'Demo',
        badge: 'Demo · izmišljeni podaci',
        back: '‹ Predstavljanje',
        reset: 'Vrati demo na početak',
        pill: 'Demo podaci',
        guideKicker: 'Tok prezentacije · oko 90 sekundi',
        guideTitle: 'Jedan predmet, od pošte do troškovnika',
        steps: [
            [
                'Jutarnji pregled',
                'Ekran „Danas“: ročište u 11:00, rok 13.11., provjera u pisarnici.',
            ],
            [
                'Fotografišite dokument',
                'Dodirnite „Fotografiši“, zatim okidač.',
            ],
            [
                'Pregledajte unos',
                'Provjerite polja i sačuvajte u knjigu pošte.',
            ],
            [
                'Potvrdite rok',
                'Označite pravilo, početak i posljednji dan, pa „Potvrdi rok“.',
            ],
            [
                'Rok u kalendaru',
                'Otvorite „Kalendar“: 26.11. i podsjetnici 23. i 25.11.',
            ],
            [
                'Bilješka glasom',
                '„Danas“ → „Diktiraj“. Ispravite sudnicu 21 → 12, potvrdite i sačuvajte.',
            ],
            [
                'Podnesak i podsjetnik',
                '„Danas“ → „Podnesak“. Priložite dokaz i sačuvajte.',
            ],
            ['Troškovnik', 'U predmetu otvorite „Troškovnik“.'],
            [
                'Odobrite nacrt',
                'Potvrdite preostale stavke, zatim „Odobri nacrt“.',
            ],
        ] as const,
        guideNote:
            'Stanje je izmišljeno i čuva se najviše 24 sata. „Vrati demo na početak“ briše sve unose.',
        sheetTitle: 'Demo podaci',
        sheetText:
            'Predmet, stranke, dokumenti i iznosi su izmišljeni. Ništa se ne šalje sudu, stranci ni trećim licima. Unosi se brišu nakon 24 sata ili kada vratite demo na početak.',
        phoneLabel: 'Aplikacija Ročište s demo podacima',
        blocked:
            'Prijavljeni ste kao korisnik kancelarije. Demo se otvara samo bez prijave, da se vaši podaci ne bi miješali s demo podacima.',
        openApp: 'Otvori aplikaciju',
    },

    mobile: {
        offline:
            'Nema veze sa serverom. Provjerite internet i pokušajte ponovo.',
        genericError: 'Došlo je do greške. Pokušajte ponovo.',
        retry: 'Pokušaj ponovo',
        loading: 'Učitavam…',
        cameraDenied:
            'Kamera nije dozvoljena. Dozvolite pristup u postavkama telefona.',
        micDenied:
            'Mikrofon nije dozvoljen. Dozvolite pristup u postavkama telefona.',
        chooseFile: 'Odaberi datoteku (PDF ili slika)',
        chooseFromLibrary: 'Odaberi iz galerije',
        captureProof: 'Fotografiši',
        signedInAs: 'Prijavljeni ste kao',
        server: 'Server',
        exportFailed: 'Izvoz nije uspio. Pokušajte ponovo.',
        uploading: 'Šaljem dokument…',
    },

    status: {
        proposed: 'Predloženo · čeka pregled',
        confirmed: 'Potvrdio advokat',
        urgent: 'Potvrdio advokat · ističe uskoro',
        recorded: 'Evidentirano',
        fulfilled: 'Ispunjeno',
    },

    tabs: {
        today: 'Danas',
        matters: 'Predmeti',
        calendar: 'Kalendar',
        reminders: 'Podsjetnici',
        mail: 'Pošta',
    },

    common: {
        back: 'Nazad',
        close: 'Zatvori',
        cancel: 'Odustani',
        save: 'Sačuvaj',
        sourceDocument: 'Izvorni dokument ›',
        open: 'Otvori ›',
        currency: 'KM',
        dateHint: 'Unesite datum u obliku dd.mm.gggg.',
        removeItem: 'Ukloni stavku',
        mainNav: 'Glavna navigacija',
    },

    auth: {
        loginTitle: 'Prijava',
        loginDescription: 'Unesite e-mail i lozinku kancelarije.',
        email: 'E-mail',
        password: 'Lozinka',
        remember: 'Zapamti me na ovom uređaju',
        submit: 'Prijavi se',
        noAccount: 'Nemate račun?',
        registerLink: 'Registrujte kancelariju',
        backHome: '‹ Ročište',
        forgot: 'Zaboravili ste lozinku?',
    },

    newHearing: {
        title: 'Zakaži ročište',
        date: 'Datum ročišta',
        time: 'Vrijeme',
        location: 'Sudnica',
        locationPlaceholder: 'npr. Sudnica 12',
        venue: 'Sud',
        description: 'Napomena',
        descriptionPlaceholder: 'npr. glavna rasprava, saslušanje svjedoka',
        reminders: 'Podsjetnici',
        remindBefore: (days: number, date: string | null) =>
            `${days === 1 ? '1 dan' : `${days} dana`} prije${date ? ` · ${date}` : ''}`,
        remindersNote:
            'Podsjetnici se javljaju na ekranu Danas i u jutarnjem e-mailu.',
        submit: 'Zakaži ročište',
    },

    newReminder: {
        title: 'Novi podsjetnik',
        back: 'Nazad',
        intro: 'Podsjetnik za sebe: uz predmet ili opći (npr. nazvati klijenta, platiti članarinu).',
        text: 'Na šta da vas podsjetimo?',
        textPlaceholder: 'npr. Nazvati klijenta zbog punomoći',
        date: 'Datum',
        time: 'Vrijeme (opcionalno)',
        tomorrow: 'Sutra',
        inThreeDays: 'Za 3 dana',
        inWeek: 'Za sedmicu',
        matter: 'Predmet (opcionalno)',
        noMatter: 'Bez predmeta (opći podsjetnik)',
        detail: 'Napomena (opcionalno)',
        emailNote:
            'Podsjetnik se javlja na ekranu Danas i u jutarnjem e-mailu tog dana.',
        submit: 'Sačuvaj podsjetnik',
    },

    remindersPage: {
        title: 'Podsjetnici',
        intro: 'Svi podsjetnici od danas nadalje: vaši, za rokove i za ročišta. Svako jutro u 7:00 stižu i na e-mail.',
        add: 'Novi podsjetnik',
        today: 'Danas',
        empty: 'Nema zakazanih podsjetnika. Dodajte svoj ili zakažite ročište u predmetu.',
        check: 'Označi kao provjereno',
        automatic: 'Postavljeno uz rok ili ročište',
        delete: 'Obriši podsjetnik',
        confirmDelete: (text: string) => `Obrisati podsjetnik „${text}“?`,
    },

    verify: {
        title: 'Potvrdite e-mail adresu',
        text: 'Poslali smo link za potvrdu na',
        hint: 'Otvorite e-mail i kliknite „Potvrdi e-mail adresu“. Ako ga ne vidite, provjerite i folder za neželjenu poštu (spam).',
        sent: 'Novi link je poslan.',
        resend: 'Pošalji link ponovo',
        wrongEmail: 'Pogrešna adresa? Promijenite je',
        logout: 'Odjava',
    },

    forgot: {
        title: 'Zaboravljena lozinka',
        text: 'Unesite e-mail adresu s kojom se prijavljujete. Poslat ćemo vam link za novu lozinku.',
        submit: 'Pošalji link',
        back: '‹ Nazad na prijavu',
    },

    reset: {
        title: 'Nova lozinka',
        text: 'Odaberite novu lozinku za svoj račun.',
        password: 'Nova lozinka',
        confirm: 'Ponovite novu lozinku',
        submit: 'Sačuvaj novu lozinku',
    },

    settings: {
        title: 'Postavke',
        back: '‹ Danas',
        intro: 'Vaši podaci za prijavu i sigurnost računa.',
        profile: 'Podaci o korisniku',
        profileHelp:
            'Ime se prikazuje u jutarnjem pregledu i u dnevniku izmjena. Na e-mail se prijavljujete.',
        office: 'Kancelarija',
        name: 'Ime i prezime',
        email: 'E-mail',
        saveProfile: 'Sačuvaj podatke',
        digest: 'Jutarnji e-mail',
        digestHelp:
            'Svako jutro u 7:00: današnja ročišta, rokovi koji ističu i podsjetnici. Ne šalje se kad taj dan nema ničega.',
        digestLabel: (email: string) => `Šalji pregled na ${email}`,
        password: 'Promjena lozinke',
        passwordHelp:
            'Za promjenu je potrebna trenutna lozinka. Nakon promjene ostajete prijavljeni na ovom uređaju.',
        currentPassword: 'Trenutna lozinka',
        newPassword: 'Nova lozinka',
        confirmPassword: 'Ponovite novu lozinku',
        savePassword: 'Promijeni lozinku',
        logout: 'Odjava',
        logoutTitle: 'Odjava',
        logoutHelp:
            'Odjavite se kada završite rad na zajedničkom ili tuđem računaru.',
        saved: 'Sačuvano',
        open: 'Postavke',
    },
} as const;

export type Bs = typeof bs;
