import Divi4Module from '../divi4-module';

// D4 has two shortcode tags; both variants share the same preview renderer.
class Divi4FullwidthModule extends Divi4Module {
  static slug = 'd4_module_fullwidth';

  // D4's component registry requires an own prototype.render method.
  render() {
    return super.render();
  }
}

export default Divi4FullwidthModule;
