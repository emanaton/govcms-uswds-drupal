**USWDS MIXIN/FUNCTION EXAMPLES from USWDS v2.2.1**

[USWDS Utility Page](https://designsystem.digital.gov/utilities/)

[USWDS Design Token Page](https://designsystem.digital.gov/design-tokens/)

***BORDER***
```
.myclass {
  @include u-border-left(1, 'accent-cool-dark');
}
```
renders as: `border-left: 0.5rem solid #8b0a03;`


```
.myclass {
  @include u-border(2px, 'base');
}
```
renders as: `border: 2px solid #757575;`


```
.myclass {
  @include u-border('base-light');
}
```
renders as: `border-color: #adadad; border-style: solid;`


***MARGIN***
```
.myclass {
  @include u-margin-top(0.5);
}
```
renders as: `margin-top: 0.25rem;`


```
.myclass {
  @include u-margin-x(4, !important);
}
```
renders as: `margin-left: 2rem !important; margin-right: 2rem !important;`


```
.myclass {
  @include u-margin(0);
}
```
renders as: `margin: 0;`


```
.myclass {
  @include u-margin-bottom(-1);
}
```
renders as: `margin-bottom: -0.5rem;`



***PADDING***
```
.myclass {
  @include u-padding-top(4);
}
```
renders as: `padding-top: 2rem;`


```
.myclass {
  @include u-padding-y(6);
}
```
renders as: `padding-bottom: 3rem; padding-top: 3rem;`


***FONT***
```
.myclass {
  @include u-font('sans', 8);
}
```
renders as: `font-family: Source Sans Pro Web, sans-serif; font-size: 1.33rem;`


```
.myclass {
  @include u-font('sans', 'sm');
}
```
renders as: `font-family: Source Sans Pro Web, sans-serif; font-size: 1.13rem;`


***TEXT***
```
.myclass {
  @include u-text('primary');
}
```
renders as: `color: #0b4778;`


```
.myclass {
  @include u-text('ink');

}
```
renders as: `color: #1b1b1b;`


```
.myclass {
  @include u-text('ink', 'italic');
}
```
renders as: `color: #1b1b1b; font-style: italic;`


***BG***
```
.myclass {
  @include u-bg('base-lighter');
}
```
renders as: `background-color: #e6e6e6;`


***AT MEDIA***
```
.myclass {
  @include at-media('tablet') {
    max-width: 60%;
  }
}
```
renders as:` @media all and (min-width: 40em) { .myclass { max-width: 60%; } }`


```
.myclass {
  @include at-media-max('mobile-lg') {
    width: 100%;
  }
}
```
renders as: `@media all and (max-width: 29.99em) { .myclass { width: 100%; } }`


***UNITS function***
```
.myclass {
  margin-left: units(4);
}
```
renders as: `margin-left: 2rem;`

same as: `@include u-margin-left(4);`


***COLOR function***
```
.myclass {
  color: color('accent-cool');
}
```
renders as: `color: #b50909;`

same as: `@include u-text('accent-cool');`


```
.myclass {
  background-color: rgba(color('accent-warm-lighter'), 0.8);
}
```
renders as: `background-color: rgba(254, 240, 200, 0.8);`


***FONT WEIGHT function***
```
.myclass {
  font-weight: font-weight('bold');
}
```
renders as: `font-weight: bold;`

same as: `@include u-text('bold');`
