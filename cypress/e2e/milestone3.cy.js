describe('Hot Wheels Market Tracker - Milestone 3', () => {

    before(() => {
        cy.exec('php artisan cache:clear');
        cy.exec('php artisan db:seed --class=CypressTestSeeder');
    });

    beforeEach(() => {
        cy.exec('php artisan cache:clear');
    });


    /*
    |--------------------------------------------------------------------------
    | SECURITY TESTS
    |--------------------------------------------------------------------------
    */


    /*
    |--------------------------------------------------------------------------
    | SEC-1 - Security Headers
    |--------------------------------------------------------------------------
    */
    it('returns required security headers', () => {

        cy.exec(
            'curl -s -D - -o /dev/null http://127.0.0.1:8000/login'
        ).then((result) => {

            const headers =
                result.stdout.toLowerCase();

            expect(headers)
                .to.include(
                    'content-security-policy:'
                );

            expect(headers)
                .to.include(
                    'x-frame-options: deny'
                );

            expect(headers)
                .to.include(
                    'x-content-type-options: nosniff'
                );

            expect(headers)
                .to.include(
                    'referrer-policy: strict-origin-when-cross-origin'
                );
        });
    });


    /*
    |--------------------------------------------------------------------------
    | SEC-2 - XSS Protection
    |--------------------------------------------------------------------------
    */
    it('does not execute XSS entered into car search', () => {

        loginCollector();

        const xss =
            '<script>alert("cypress-xss")</script>';

        cy.visit(
            '/cars?model=' + encodeURIComponent(xss),
            {
                onBeforeLoad(win) {
                    cy.stub(win, 'alert')
                        .as('alert');
                },
            }
        );

        cy.get('@alert')
            .should('not.have.been.called');

        cy.document().then((document) => {

            expect(
                document.documentElement.innerHTML
            ).not.to.include(xss);
        });
    });


    /*
    |--------------------------------------------------------------------------
    | SEC-3 - Administrator Access Protection
    |--------------------------------------------------------------------------
    */
    it('prevents a collector from accessing admin pages', () => {

        loginCollector();

        cy.request({
            url: '/admin',
            failOnStatusCode: false,
        }).then((response) => {

            expect(response.status)
                .to.eq(403);
        });
    });


    /*
    |--------------------------------------------------------------------------
    | SEC-4 - Safe Error Handling
    |--------------------------------------------------------------------------
    */
    it('shows a safe 404 without exposing internal details', () => {

        cy.request({
            url: '/this-page-does-not-exist-cypress',
            failOnStatusCode: false,
        }).then((response) => {

            expect(response.status)
                .to.eq(404);

            expect(response.body)
                .not.to.contain('Stack trace');

            expect(response.body)
                .not.to.contain(
                    'vendor/laravel/framework'
                );

            expect(response.body)
                .not.to.contain(
                    'QueryException'
                );

            expect(response.body)
                .not.to.contain(
                    'SQLSTATE'
                );
        });
    });


    /*
    |--------------------------------------------------------------------------
    | SEC-5 - Login Rate Limiting
    |--------------------------------------------------------------------------
    */
    it('rate limits repeated failed login attempts', () => {

        cy.intercept('POST', '/login')
            .as('loginRequest');

        for (
            let attempt = 1;
            attempt <= 6;
            attempt++
        ) {

            cy.visit('/login');

            cy.get(
                '[data-test="login-button"]',
                { timeout: 10000 }
            )
                .should('be.visible');

            cy.get(
                'input[name="email"]'
            )
                .should('be.visible')
                .clear()
                .type(
                    'cypress@example.com'
                );

            cy.get(
                'input[name="password"]'
            )
                .should('be.visible')
                .clear()
                .type(
                    'wrongpassword',
                    { log: false }
                );

            cy.get(
                '[data-test="login-button"]'
            )
                .should('be.enabled')
                .click();

            cy.wait('@loginRequest')
                .then((interception) => {

                    const status =
                        interception.response
                            .statusCode;

                    if (attempt <= 5) {

                        expect([
                            302,
                            303,
                        ]).to.include(status);

                    } else {

                        expect(status)
                            .to.eq(429);
                    }
                });
        }
    });



    /*
    |--------------------------------------------------------------------------
    | ADVANCED SEARCH / FILTER / SORT TESTS
    |--------------------------------------------------------------------------
    */


    /*
    |--------------------------------------------------------------------------
    | FILTER-1 - Model Search
    |--------------------------------------------------------------------------
    */
    it('searches cars by model name', () => {

        loginCollector();

        cy.visit('/cars');

        cy.get('#model')
            .should('be.visible')
            .type('Cypress Beta');

        applyFilters();

        cy.contains(
            'article h2',
            'Cypress Beta'
        )
            .should('be.visible');

        cy.contains(
            'article h2',
            'Cypress Alpha'
        )
            .should('not.exist');

        cy.contains(
            'article h2',
            'Cypress Gamma'
        )
            .should('not.exist');
    });


    /*
    |--------------------------------------------------------------------------
    | FILTER-2 - Series Search
    |--------------------------------------------------------------------------
    */
    it('searches cars by series name', () => {

        loginCollector();

        cy.visit('/cars');

        cy.get('#series')
            .should('be.visible')
            .type(
                'Cypress Filter Series'
            );

        applyFilters();

        cy.contains(
            'article h2',
            'Cypress Alpha'
        )
            .should('be.visible');

        cy.contains(
            'article h2',
            'Cypress Beta'
        )
            .should('be.visible');

        cy.contains(
            'article h2',
            'Cypress Gamma'
        )
            .should('be.visible');
    });


    /*
    |--------------------------------------------------------------------------
    | FILTER-3 - Release Year
    |--------------------------------------------------------------------------
    */
    it('filters cars by release year', () => {

        loginCollector();

        cy.visit('/cars');

        cy.get('#series')
            .type(
                'Cypress Filter Series'
            );

        cy.get('#year')
            .select('2024');

        applyFilters();

        cy.contains(
            'article h2',
            'Cypress Beta'
        )
            .should('be.visible');

        cy.contains(
            'article h2',
            'Cypress Alpha'
        )
            .should('not.exist');

        cy.contains(
            'article h2',
            'Cypress Gamma'
        )
            .should('not.exist');
    });


    /*
    |--------------------------------------------------------------------------
    | FILTER-4 - TH Category
    |--------------------------------------------------------------------------
    */
    it('filters cars by Treasure Hunt category', () => {

        loginCollector();

        cy.visit('/cars');

        cy.get('#series')
            .type(
                'Cypress Filter Series'
            );

        cy.get('#category')
            .select('TH');

        applyFilters();

        cy.contains(
            'article h2',
            'Cypress Alpha'
        )
            .should('be.visible');

        cy.contains(
            'article h2',
            'Cypress Beta'
        )
            .should('not.exist');

        cy.contains(
            'article h2',
            'Cypress Gamma'
        )
            .should('not.exist');
    });


    /*
    |--------------------------------------------------------------------------
    | FILTER-5 - STH Category
    |--------------------------------------------------------------------------
    */
    it('filters cars by Super Treasure Hunt category', () => {

        loginCollector();

        cy.visit('/cars');

        cy.get('#series')
            .type(
                'Cypress Filter Series'
            );

        cy.get('#category')
            .select('STH');

        applyFilters();

        cy.contains(
            'article h2',
            'Cypress Beta'
        )
            .should('be.visible');

        cy.contains(
            'article h2',
            'Cypress Gamma'
        )
            .should('be.visible');

        cy.contains(
            'article h2',
            'Cypress Alpha'
        )
            .should('not.exist');
    });


    /*
    |--------------------------------------------------------------------------
    | SORT-1 - Newest First
    |--------------------------------------------------------------------------
    */
    it('sorts cars newest first', () => {

        loginCollector();

        cy.visit('/cars');

        cy.get('#series')
            .type(
                'Cypress Filter Series'
            );

        cy.get('#sort')
            .select('year_desc');

        applyFilters();

        getDisplayedCarNames()
            .then((names) => {

                expect(names)
                    .to.deep.equal([
                        'Cypress Gamma',
                        'Cypress Beta',
                        'Cypress Alpha',
                    ]);
            });
    });


    /*
    |--------------------------------------------------------------------------
    | SORT-2 - Oldest First
    |--------------------------------------------------------------------------
    */
    it('sorts cars oldest first', () => {

        loginCollector();

        cy.visit('/cars');

        cy.get('#series')
            .type(
                'Cypress Filter Series'
            );

        cy.get('#sort')
            .select('year_asc');

        applyFilters();

        getDisplayedCarNames()
            .then((names) => {

                expect(names)
                    .to.deep.equal([
                        'Cypress Alpha',
                        'Cypress Beta',
                        'Cypress Gamma',
                    ]);
            });
    });


    /*
    |--------------------------------------------------------------------------
    | SORT-3 - Price Low to High
    |--------------------------------------------------------------------------
    */
    it('sorts cars by price low to high', () => {

        loginCollector();

        cy.visit('/cars');

        cy.get('#series')
            .type(
                'Cypress Filter Series'
            );

        cy.get('#sort')
            .select('price_asc');

        applyFilters();

        getDisplayedCarNames()
            .then((names) => {

                expect(names)
                    .to.deep.equal([
                        'Cypress Alpha',
                        'Cypress Beta',
                        'Cypress Gamma',
                    ]);
            });
    });


    /*
    |--------------------------------------------------------------------------
    | SORT-4 - Price High to Low
    |--------------------------------------------------------------------------
    */
    it('sorts cars by price high to low', () => {

        loginCollector();

        cy.visit('/cars');

        cy.get('#series')
            .type(
                'Cypress Filter Series'
            );

        cy.get('#sort')
            .select('price_desc');

        applyFilters();

        getDisplayedCarNames()
            .then((names) => {

                expect(names)
                    .to.deep.equal([
                        'Cypress Gamma',
                        'Cypress Beta',
                        'Cypress Alpha',
                    ]);
            });
    });


    /*
    |--------------------------------------------------------------------------
    | FILTER-6 - Combined Filters
    |--------------------------------------------------------------------------
    */
    it('combines multiple advanced filters correctly', () => {

        loginCollector();

        cy.visit('/cars');

        cy.get('#model')
            .type('Cypress Gamma');

        cy.get('#series')
            .type(
                'Cypress Filter Series'
            );

        cy.get('#year')
            .select('2026');

        cy.get('#category')
            .select('STH');

        cy.get('#sort')
            .select('price_desc');

        applyFilters();

        cy.contains(
            'article h2',
            'Cypress Gamma'
        )
            .should('be.visible');

        cy.contains(
            'article h2',
            'Cypress Alpha'
        )
            .should('not.exist');

        cy.contains(
            'article h2',
            'Cypress Beta'
        )
            .should('not.exist');
    });


    /*
    |--------------------------------------------------------------------------
    | FILTER-7 - No Results
    |--------------------------------------------------------------------------
    */
    it('shows no cars found when filters have no matches', () => {

        loginCollector();

        cy.visit('/cars');

        cy.get('#model')
            .type(
                'ThisCarShouldNeverExist12345'
            );

        applyFilters();

        cy.contains('No cars found')
            .should('be.visible');
    });


    /*
    |--------------------------------------------------------------------------
    | FILTER-8 - Clear Filters
    |--------------------------------------------------------------------------
    */
    it('clears all advanced filters', () => {

        loginCollector();

        cy.visit('/cars');

        cy.get('#model')
            .type('Cypress Gamma');

        cy.get('#series')
            .type(
                'Cypress Filter Series'
            );

        cy.get('#year')
            .select('2026');

        cy.get('#category')
            .select('STH');

        cy.get('#sort')
            .select('price_desc');

        applyFilters();

        cy.contains('a', 'Clear')
            .should('be.visible')
            .click();

        cy.location('pathname')
            .should('eq', '/cars');

        cy.get('#model')
            .should('have.value', '');

        cy.get('#series')
            .should('have.value', '');

        cy.get('#year')
            .should('have.value', '');

        cy.get('#category')
            .should('have.value', '');

        cy.get('#sort')
            .should(
                'have.value',
                'year_desc'
            );
    });

});


/*
|--------------------------------------------------------------------------
| HELPERS
|--------------------------------------------------------------------------
*/


function loginCollector() {

    cy.visit('/login');

    cy.get(
        '[data-test="login-button"]',
        { timeout: 10000 }
    )
        .should('be.visible');

    cy.get(
        'input[name="email"]'
    )
        .should('be.visible')
        .clear()
        .type(
            'cypress@example.com'
        );

    cy.get(
        'input[name="password"]'
    )
        .should('be.visible')
        .clear()
        .type(
            'password',
            { log: false }
        );

    cy.get(
        '[data-test="login-button"]'
    )
        .should('be.enabled')
        .click();

    cy.location(
        'pathname',
        { timeout: 10000 }
    )
        .should(
            'eq',
            '/dashboard'
        );
}


function applyFilters() {

    cy.contains(
        'button',
        'Apply Filters'
    )
        .should('be.visible')
        .click();

    cy.location('pathname')
        .should('eq', '/cars');
}


function getDisplayedCarNames() {

    return cy
        .get('article h2')
        .then(($cars) => {

            return [...$cars]
                .map((car) =>
                    car.innerText.trim()
                );
        });
}