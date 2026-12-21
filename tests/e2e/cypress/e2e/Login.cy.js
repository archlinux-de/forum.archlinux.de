describe('Login', () => {
  function logIn(remember) {
    const name = 'tester' + Cypress._.sampleSize('abcdefghijklmnopqrstuvwxyz', 16).join('')
    const password = 'password1234'
    cy.register(name, password, name + '@archlinux.de')
    cy.clearCookies()
    cy.visit('/')
    cy.get('.item-logIn button').click()
    cy.get('input[name=identification]').type(name)
    cy.get('input[name=password]').type(password)
    if (remember) {
      cy.get('.LogInModal input[type=checkbox]').check()
    }
    cy.get('.LogInModal button[type=submit]').click()
    cy.get('.item-session .username').should('contain', name)
    return name
  }

  it('restores a remembered login after the session cookie expires', () => {
    const name = logIn(true)
    cy.clearCookie('flarum_session')
    cy.reload()
    cy.get('.item-session .username').should('contain', name)
  })

  it('ends a regular login when the session cookie expires', () => {
    logIn(false)
    cy.clearCookie('flarum_session')
    cy.reload()
    cy.get('.item-logIn button').should('be.visible')
  })
})
