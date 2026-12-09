import React from 'react';
import { renderToStaticMarkup } from 'react-dom/server.node';
import has from 'lodash/has';

import Divi4Module from '../../divi4-module';
import Divi4FullwidthModule from '..';

describe( 'D4 fullwidth module preview registration', () => {
  it( 'provides the own render method required by the D4 component registry', () => {
    // D4 uses lodash.has(component, 'prototype.render') when registering previews.
    expect( has( Divi4FullwidthModule, 'prototype.render' ) ).toBe( true );
    expect( Divi4FullwidthModule.slug ).toBe( 'd4_module_fullwidth' );
  } );

  it.each( [ undefined, 'h3' ] )( 'shares the regular preview with heading %s', ( headingLevel ) => {
    const props = {
      title:        'Fullwidth preview title',
      header_level: headingLevel,
      content:      () => <p>Fullwidth preview content</p>,
    };

    const regularMarkup = renderToStaticMarkup( <Divi4Module { ...props } /> );
    const fullwidthMarkup = renderToStaticMarkup( <Divi4FullwidthModule { ...props } /> );

    expect( fullwidthMarkup ).toBe( regularMarkup );
    expect( fullwidthMarkup ).toContain( `<${ headingLevel || 'h2' } class="example_d4_module_title">Fullwidth preview title` );
    expect( fullwidthMarkup ).toContain( '<p>Fullwidth preview content</p>' );
  } );
} );
