/**
 * MOON — homepage interactions: hero parallax, clothing rack, style studio,
 * product carousel, campaign parallax, scroll story and testimonials.
 *
 * No dependencies. Loaded on the front page only.
 */
(function () {
  'use strict';

  var doc = document;
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var hasHover = window.matchMedia('(hover: hover)').matches;

  /* ----------------------------------------------------------------------
   * Shared scroll engine
   * -------------------------------------------------------------------- */
  var tasks = [];
  var ticking = false;

  function runTasks() {
    ticking = false;

    for (var i = 0; i < tasks.length; i += 1) {
      tasks[i]();
    }
  }

  function onScroll(task) {
    tasks.push(task);
    task();

    if (tasks.length === 1) {
      window.addEventListener('scroll', function () {
        if (!ticking) {
          ticking = true;
          window.requestAnimationFrame(runTasks);
        }
      }, { passive: true });

      window.addEventListener('resize', function () {
        if (!ticking) {
          ticking = true;
          window.requestAnimationFrame(runTasks);
        }
      });
    }
  }

  function clamp(value, min, max) {
    return Math.min(max, Math.max(min, value));
  }

  function piecewise(value, stops, outputs) {
    if (value <= stops[0]) {
      return outputs[0];
    }

    for (var i = 1; i < stops.length; i += 1) {
      if (value <= stops[i]) {
        var span = stops[i] - stops[i - 1] || 1;
        var ratio = (value - stops[i - 1]) / span;
        return outputs[i - 1] + (outputs[i] - outputs[i - 1]) * ratio;
      }
    }

    return outputs[outputs.length - 1];
  }

  /* ----------------------------------------------------------------------
   * Hero
   * -------------------------------------------------------------------- */
  var hero = doc.querySelector('[data-moon-hero]');

  if (hero) {
    window.requestAnimationFrame(function () {
      hero.classList.add('is-ready');
    });

    var heroNoAnim = hero.classList.contains('moon-hero--no-anim');

    if (hero.hasAttribute('data-moon-hero-slider')) {
      var heroSlides = Array.prototype.slice.call(hero.querySelectorAll('[data-moon-hero-slide]'));
      var heroDots = Array.prototype.slice.call(hero.querySelectorAll('[data-moon-hero-to]'));
      var heroIndex = 0;
      var heroTimer = null;
      var heroTouchX = null;
      function heroSet(index) {
        if (!heroSlides.length) return;
        heroIndex = (index + heroSlides.length) % heroSlides.length;
        heroSlides.forEach(function (slide, i) {
          var active = i === heroIndex;
          slide.classList.toggle('is-active', active);
          slide.setAttribute('aria-hidden', active ? 'false' : 'true');
        });
        heroDots.forEach(function (dot, i) {
          var active = i === heroIndex;
          dot.classList.toggle('is-active', active);
          dot.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
      }
      function heroStop() {
        if (heroTimer) window.clearInterval(heroTimer);
        heroTimer = null;
      }
      function heroStart() {
        heroStop();
        if (reduceMotion || heroNoAnim || heroSlides.length < 2 || document.hidden) return;
        heroTimer = window.setInterval(function () { heroSet(heroIndex + 1); }, 6500);
      }
      var heroPrev = hero.querySelector('[data-moon-hero-prev]');
      var heroNext = hero.querySelector('[data-moon-hero-next]');
      if (heroPrev) heroPrev.addEventListener('click', function () { heroSet(heroIndex - 1); heroStart(); });
      if (heroNext) heroNext.addEventListener('click', function () { heroSet(heroIndex + 1); heroStart(); });
      heroDots.forEach(function (dot, i) {
        dot.addEventListener('click', function () { heroSet(i); heroStart(); });
      });
      hero.addEventListener('mouseenter', heroStop);
      hero.addEventListener('mouseleave', heroStart);
      hero.addEventListener('focusin', heroStop);
      hero.addEventListener('focusout', heroStart);
      hero.addEventListener('touchstart', function (event) {
        heroTouchX = event.changedTouches && event.changedTouches.length ? event.changedTouches[0].clientX : null;
      }, { passive: true });
      hero.addEventListener('touchend', function (event) {
        if (heroTouchX === null || !event.changedTouches || !event.changedTouches.length) return;
        var delta = event.changedTouches[0].clientX - heroTouchX;
        heroTouchX = null;
        if (Math.abs(delta) > 45) { heroSet(heroIndex + (delta < 0 ? 1 : -1)); heroStart(); }
      }, { passive: true });
      document.addEventListener('visibilitychange', function () {
        if (document.hidden) heroStop(); else heroStart();
      });
      heroSet(0);
      heroStart();
    }

    /* Interactive outfit hero: click, keyboard arrows and drag-to-dress.
       The CSS owns the crossfade; this only moves `is-active` between the
       stacked layers, so the framing can never jump. */
    var outfitRail = hero.querySelector('[data-moon-outfit-rail]');

    if (outfitRail) {
      var outfitStage = hero.querySelector('[data-moon-outfit-stage]');
      var outfitLayers = Array.prototype.slice.call(hero.querySelectorAll('[data-moon-outfit-img]'));
      var outfitThumbs = Array.prototype.slice.call(outfitRail.querySelectorAll('[data-moon-outfit]'));
      var outfitStatus = hero.querySelector('[data-moon-outfit-status]');
      var outfitIndex = 0;

      var setOutfit = function (next, announce) {
        if (!outfitThumbs.length || next < 0 || next >= outfitThumbs.length) {
          return;
        }

        outfitIndex = next;

        outfitLayers.forEach(function (layer) {
          layer.classList.toggle('is-active', parseInt(layer.getAttribute('data-moon-outfit-img'), 10) === outfitIndex);
        });

        outfitThumbs.forEach(function (thumb) {
          var active = parseInt(thumb.getAttribute('data-moon-outfit'), 10) === outfitIndex;
          thumb.classList.toggle('is-active', active);
          thumb.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        if (announce && outfitStatus) {
          outfitStatus.textContent = outfitThumbs[outfitIndex].getAttribute('data-label') || '';
        }
      };

      outfitThumbs.forEach(function (thumb) {
        thumb.addEventListener('click', function () {
          setOutfit(parseInt(thumb.getAttribute('data-moon-outfit'), 10), true);
        });

        thumb.addEventListener('keydown', function (event) {
          var delta = 0;

          if ('ArrowDown' === event.key || 'ArrowRight' === event.key) { delta = 1; }
          if ('ArrowUp' === event.key || 'ArrowLeft' === event.key) { delta = -1; }
          if (!delta) { return; }

          event.preventDefault();

          var next = (outfitIndex + delta + outfitThumbs.length) % outfitThumbs.length;
          setOutfit(next, true);
          outfitThumbs[next].focus();
        });

        thumb.addEventListener('dragstart', function (event) {
          if (event.dataTransfer) {
            event.dataTransfer.effectAllowed = 'copy';
            event.dataTransfer.setData('text/plain', thumb.getAttribute('data-moon-outfit'));
          }

          thumb.classList.add('is-dragging');

          if (outfitStage) { outfitStage.classList.add('is-drop-ready'); }
        });

        thumb.addEventListener('dragend', function () {
          thumb.classList.remove('is-dragging');

          if (outfitStage) { outfitStage.classList.remove('is-drop-ready'); }
        });
      });

      if (outfitStage) {
        outfitStage.addEventListener('dragover', function (event) {
          event.preventDefault();

          if (event.dataTransfer) { event.dataTransfer.dropEffect = 'copy'; }

          outfitStage.classList.add('is-drop-ready');
        });

        outfitStage.addEventListener('dragleave', function (event) {
          if (!outfitStage.contains(event.relatedTarget)) {
            outfitStage.classList.remove('is-drop-ready');
          }
        });

        outfitStage.addEventListener('drop', function (event) {
          event.preventDefault();
          outfitStage.classList.remove('is-drop-ready');

          var dropped = parseInt(event.dataTransfer ? event.dataTransfer.getData('text/plain') : '', 10);

          if (!isNaN(dropped)) { setOutfit(dropped, true); }
        });
      }
    }

    /* No scroll listener here on purpose: the hero photo is a plain
       object-fit image and must never move, scale or fade with the scroll
       position (that was the source of the shaking/zooming bug). */
  }

  /* ----------------------------------------------------------------------
   * Clothing rack — stable slot state, explicit restore, no item recycling.
   * -------------------------------------------------------------------- */
  var rack = doc.querySelector('[data-moon-rack]');

  if (rack) {
    var rackData = [];
    try { rackData = JSON.parse(rack.getAttribute('data-items') || '[]'); } catch (error) { rackData = []; }

    var stage = rack.querySelector('[data-moon-rack-stage]');
    var panel = rack.querySelector('[data-moon-rack-panel]');
    var slots = Array.prototype.slice.call(rack.querySelectorAll('.moon-rack__slot'));
    var photo = rack.querySelector('[data-moon-rack-photo]');
    var rackEn = rack.querySelector('[data-moon-rack-en]');
    var rackName = rack.querySelector('[data-moon-rack-name]');
    var rackPrice = rack.querySelector('[data-moon-rack-price]');
    var rackNote = rack.querySelector('[data-moon-rack-note]');
    var rackSwatches = rack.querySelector('[data-moon-rack-swatches]');
    var rackVariations = rack.querySelector('[data-moon-rack-variations]');
    var rackThumbs = rack.querySelector('[data-moon-rack-thumbs]');
    var rackAdd = rack.querySelector('[data-moon-rack-add]');
    var rackAddLabel = rack.querySelector('[data-moon-rack-add-label]');
    var rackReturn = rack.querySelector('[data-moon-rack-return]');
    var rackClose = rack.querySelector('[data-moon-rack-close]');
    var current = -1;
    var taken = Object.create(null);

    function renderSlotState(index) {
      var slot = slots[index];
      if (!slot) return;
      var isTaken = !!taken[index];
      slot.classList.toggle('is-taken', isTaken);
      var hanger = slot.querySelector('[data-moon-hanger]');
      if (hanger) {
        hanger.hidden = isTaken;
        hanger.setAttribute('aria-hidden', isTaken ? 'true' : 'false');
        hanger.tabIndex = isTaken ? -1 : 0;
      }
      var restore = slot.querySelector('[data-moon-rack-restore]');
      if (isTaken && !restore) {
        restore = doc.createElement('button');
        restore.type = 'button';
        restore.className = 'moon-rack__restore';
        restore.setAttribute('data-moon-rack-restore', String(index));
        restore.textContent = 'بازگرداندن';
        restore.setAttribute('aria-label', 'بازگرداندن ' + ((rackData[index] && rackData[index].name) || 'لباس') + ' به رگال');
        slot.appendChild(restore);
      } else if (!isTaken && restore) {
        restore.remove();
      }
    }

    function renderAllSlots() {
      slots.forEach(function (_, index) { renderSlotState(index); });
    }

    function renderThumbs(exceptIndex) {
      if (!rackThumbs) return;
      rackThumbs.innerHTML = '';
      rackData.forEach(function (item, index) {
        if (index === exceptIndex || taken[index]) return;
        var button = doc.createElement('button');
        button.type = 'button';
        button.className = 'moon-rack__thumb';
        button.setAttribute('data-moon-rack-thumb', String(index));
        button.setAttribute('aria-label', 'انتخاب ' + item.name);
        var image = doc.createElement('img');
        image.src = item.image;
        image.alt = '';
        image.width = 640;
        image.height = 1024;
        image.loading = 'lazy';
        button.appendChild(image);
        var eye = doc.createElement('span');
        eye.className = 'moon-rack__thumb-eye';
        eye.setAttribute('aria-hidden', 'true');
        eye.innerHTML = '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
        button.appendChild(eye);
        rackThumbs.appendChild(button);
      });
      rackThumbs.hidden = !rackThumbs.children.length;
    }

    function fillPanel(index) {
      var item = rackData[index];
      if (!item) return false;
      current = index;
      if (photo) { photo.src = item.image; photo.alt = item.name || ''; }
      if (rackName) rackName.textContent = item.name || '';
      
      if (rackEn) rackEn.textContent = item.en || '';
      
      if (rackPrice) rackPrice.innerHTML = item.price || '';
      if (rackNote) { rackNote.textContent = item.note || ''; rackNote.hidden = !item.note; }
      if (rackSwatches) rackSwatches.innerHTML = '';
      (item.colors || []).forEach(function (color, colorIndex) {
        var swatch = doc.createElement('button');
        swatch.type = 'button';
        swatch.className = 'moon-rack__swatch' + (colorIndex === 0 ? ' is-active' : '');
        swatch.style.backgroundColor = color;
        swatch.setAttribute('aria-label', 'رنگ ' + (colorIndex + 1));
        swatch.setAttribute('aria-pressed', colorIndex === 0 ? 'true' : 'false');
        if (rackSwatches) rackSwatches.appendChild(swatch);
      });
      if (rackVariations) rackVariations.innerHTML = '';
      if (rackAdd) {
        rackAdd.removeAttribute('data-moon-add');
        rackAdd.removeAttribute('data-moon-look-add');
        rackAdd.classList.remove('is-disabled');
        rackAdd.removeAttribute('aria-disabled');
        if (item.addId) {
          rackAdd.setAttribute('data-moon-add', String(item.addId));
          rackAdd.removeAttribute('href');
          if (rackAddLabel) rackAddLabel.textContent = 'افزودن به سبد خرید';
        } else if (item.variationOptions && item.variationOptions.length && item.variations && item.variations.length) {
          rackAdd.removeAttribute('href');
          rackAdd.classList.add('is-disabled');
          rackAdd.setAttribute('aria-disabled', 'true');
          if (rackAddLabel) rackAddLabel.textContent = 'ابتدا گزینه‌ها را انتخاب کنید';
          var selectedAttributes = {};
          var updateVariableAdd = function () {
            var allSelected = item.variationOptions.every(function (attribute) { return !!selectedAttributes[attribute.key]; });
            var found = allSelected ? item.variations.find(function (variation) {
              return item.variationOptions.every(function (attribute) { return String((variation.attributes || {})[attribute.key] || '') === String(selectedAttributes[attribute.key]); });
            }) : null;
            if (found) {
              rackAdd.setAttribute('data-moon-look-add', JSON.stringify([{ id: item.productId, variation: found.id, attributes: selectedAttributes }]));
              rackAdd.classList.remove('is-disabled');
              rackAdd.removeAttribute('aria-disabled');
              if (rackAddLabel) rackAddLabel.textContent = 'افزودن به سبد خرید';
            } else {
              rackAdd.removeAttribute('data-moon-look-add');
              rackAdd.classList.add('is-disabled');
              rackAdd.setAttribute('aria-disabled', 'true');
              if (rackAddLabel) rackAddLabel.textContent = 'ابتدا گزینه‌ها را انتخاب کنید';
            }
          };
          item.variationOptions.forEach(function (attribute) {
            var label = doc.createElement('label');
            label.className = 'moon-rack__variation';
            var title = doc.createElement('span');
            title.textContent = attribute.label || 'انتخاب ویژگی';
            var select = doc.createElement('select');
            select.setAttribute('aria-label', attribute.label || 'انتخاب ویژگی');
            var placeholder = doc.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'انتخاب ' + (attribute.label || 'گزینه');
            select.appendChild(placeholder);
            (attribute.options || []).forEach(function (option) {
              var optionNode = doc.createElement('option');
              optionNode.value = option.value;
              optionNode.textContent = option.label;
              select.appendChild(optionNode);
            });
            select.addEventListener('change', function () {
              selectedAttributes[attribute.key] = select.value;
              updateVariableAdd();
            });
            label.appendChild(title);
            label.appendChild(select);
            rackVariations.appendChild(label);
          });
          updateVariableAdd();
        } else {
          rackAdd.href = item.link || (window.MOON && window.MOON.cartUrl) || '#';
          if (rackAddLabel) rackAddLabel.textContent = item.link ? 'مشاهده محصول' : 'مشاهده فروشگاه';
        }
      }
      renderThumbs(index);
      return true;
    }

    function openItem(index) {
      if (!rackData[index] || taken[index]) return;
      var hanger = slots[index] && slots[index].querySelector('[data-moon-hanger]');
      var source = hanger && hanger.querySelector('img');
      var fromRect = source ? source.getBoundingClientRect() : null;
      if (!fillPanel(index)) return;
      taken[index] = true;
      renderSlotState(index);
      stage.classList.add('is-open');
      panel.classList.add('is-open');
      panel.setAttribute('aria-hidden', 'false');
      rack.classList.add('is-dimmed');
      if (rackClose) rackClose.focus({ preventScroll: true });
      if (source && photo && fromRect && fromRect.width > 0 && fromRect.height > 0 && !reduceMotion && typeof photo.animate === 'function') {
        var targetRect = photo ? photo.getBoundingClientRect() : fromRect;
        var flyer = doc.createElement('img');
        flyer.src = source.currentSrc || source.src;
        flyer.alt = '';
        flyer.className = 'moon-rack__flyer';
        flyer.style.left = fromRect.left + 'px';
        flyer.style.top = fromRect.top + 'px';
        flyer.style.width = fromRect.width + 'px';
        flyer.style.height = fromRect.height + 'px';
        doc.body.appendChild(flyer);
        if (photo) photo.style.visibility = 'hidden';
        var dx = targetRect.left + targetRect.width / 2 - (fromRect.left + fromRect.width / 2);
        var dy = targetRect.top + targetRect.height / 2 - (fromRect.top + fromRect.height / 2);
        var scale = targetRect.width / (fromRect.width || 1);
        var animation = flyer.animate([{ transform: 'translate3d(0,0,0) scale(1)' }, { transform: 'translate3d(' + dx + 'px,' + dy + 'px,0) scale(' + scale + ')' }], { duration: 560, easing: 'cubic-bezier(.34,1.2,.64,1)', fill: 'forwards' });
        animation.onfinish = function () { flyer.remove(); if (photo) photo.style.visibility = ''; };
        animation.oncancel = function () { flyer.remove(); if (photo) photo.style.visibility = ''; };
      } else {
        if (photo) photo.style.visibility = '';
      }
    }

    function closePanel() {
      if (current < 0) return;
      panel.classList.remove('is-open');
      panel.setAttribute('aria-hidden', 'true');
      stage.classList.remove('is-open');
      rack.classList.remove('is-dimmed');
      if (photo) photo.style.visibility = '';
      current = -1;
      renderThumbs(-1);
    }

    function restoreItem(index) {
      if (!taken[index]) return;
      delete taken[index];
      renderSlotState(index);
      if (current === index) closePanel();
      else renderThumbs(current);
    }

    slots.forEach(function (slot, index) {
      var hanger = slot.querySelector('[data-moon-hanger]');
      if (hanger) {
        hanger.style.setProperty('--d', (index * 0.08) + 's');
        hanger.addEventListener('click', function () { openItem(index); });
      }
    });

    if ('IntersectionObserver' in window) {
      var rackObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) { rack.classList.add('is-in'); rackObserver.disconnect(); }
        });
      }, { rootMargin: '-60px 0px' });
      rackObserver.observe(rack);
    } else { rack.classList.add('is-in'); }

    if (rackReturn) rackReturn.addEventListener('click', function () { if (current > -1) restoreItem(current); });
    if (rackClose) rackClose.addEventListener('click', closePanel);

    rack.addEventListener('click', function (event) {
      var restore = event.target.closest('[data-moon-rack-restore]');
      if (restore) { restoreItem(parseInt(restore.getAttribute('data-moon-rack-restore'), 10)); return; }
      var close = event.target.closest('[data-moon-rack-close]');
      if (close) { closePanel(); return; }
      var swatch = event.target.closest('.moon-rack__swatch');
      if (swatch) {
        rackSwatches.querySelectorAll('.moon-rack__swatch').forEach(function (node) {
          node.classList.remove('is-active'); node.setAttribute('aria-pressed', 'false');
        });
        swatch.classList.add('is-active'); swatch.setAttribute('aria-pressed', 'true'); return;
      }
      var thumb = event.target.closest('[data-moon-rack-thumb]');
      if (thumb) openItem(parseInt(thumb.getAttribute('data-moon-rack-thumb'), 10));
    });

    doc.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && current > -1) closePanel();
    });
    renderAllSlots();
  }

  /* ----------------------------------------------------------------------
   * Style studio
   * -------------------------------------------------------------------- */
  var studio = doc.querySelector('[data-moon-studio]');

  if (studio) {
    var outfits = [];

    try {
      outfits = JSON.parse(studio.getAttribute('data-outfits') || '[]');
    } catch (error) {
      outfits = [];
    }

    if (outfits.length) {
      var images = Array.prototype.slice.call(studio.querySelectorAll('[data-moon-studio-img]'));
      var thumbs = Array.prototype.slice.call(studio.querySelectorAll('[data-moon-studio-thumb]'));
      var caption = studio.querySelector('[data-moon-studio-caption]');
      var look = studio.querySelector('[data-moon-studio-look]');
      var studioName = studio.querySelector('[data-moon-studio-name]');
      var palette = studio.querySelector('[data-moon-studio-palette]');
      var counter = studio.querySelector('[data-moon-studio-counter]');
      var studioCta = studio.querySelector('[data-moon-studio-cta]');
      var studioIndex = 0;
      var total = outfits.length;
      var captionTimer = null;
      var studioHover = false;

      var setStudio = function (next) {
        studioIndex = (next + total) % total;

        var outfit = outfits[studioIndex];

        images.forEach(function (image, index) {
          image.classList.toggle('is-active', index === studioIndex);
        });

        thumbs.forEach(function (thumb) {
          var active = parseInt(thumb.getAttribute('data-moon-studio-thumb'), 10) === studioIndex;
          thumb.classList.toggle('is-active', active);
          thumb.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        if (palette) {
          palette.innerHTML = '';
          (outfit.colors || []).forEach(function (color) {
            var dot = doc.createElement('span');
            dot.className = 'moon-studio__dot';
            dot.style.background = color;
            palette.appendChild(dot);
          });
        }

        if (counter) {
          counter.textContent = (studioIndex + 1) + ' / ' + total;
        }

        if (studioCta) {
          studioCta.removeAttribute('data-moon-add');
          studioCta.removeAttribute('data-moon-look-add');
          if (outfit.addId) {
            studioCta.setAttribute('data-moon-add', String(outfit.addId));
            studioCta.removeAttribute('href');
            studioCta.textContent = 'افزودن به سبد خرید';
          } else if (outfit.products && outfit.products.length) {
            studioCta.setAttribute('data-moon-look-add', JSON.stringify(outfit.products.map(function (id) { return { id: Number(id) }; })));
            studioCta.removeAttribute('href');
            studioCta.textContent = 'افزودن استایل به سبد';
          } else {
            if (outfit.link) { studioCta.setAttribute('href', outfit.link); }
            studioCta.textContent = 'مشاهده محصول';
          }
        }

        var applyCaption = function () {
          if (look) {
            look.textContent = 'Look ' + String(studioIndex + 1).padStart(2, '0') + ' — ' + outfit.en;
          }

          if (studioName) {
            studioName.textContent = outfit.name;
          }

          if (caption) {
            caption.classList.remove('is-changing');
          }
        };

        if (caption && !reduceMotion) {
          window.clearTimeout(captionTimer);
          caption.classList.add('is-changing');
          captionTimer = window.setTimeout(applyCaption, 200);
        } else {
          applyCaption();
        }
      };

      var go = function (direction) {
        setStudio(studioIndex + direction);
      };

      studio.querySelectorAll('[data-moon-studio-prev]').forEach(function (button) {
        button.addEventListener('click', function () {
          go(-1);
        });
      });

      studio.querySelectorAll('[data-moon-studio-next]').forEach(function (button) {
        button.addEventListener('click', function () {
          go(1);
        });
      });

      thumbs.forEach(function (thumb) {
        thumb.addEventListener('click', function () {
          setStudio(parseInt(thumb.getAttribute('data-moon-studio-thumb'), 10));
        });
      });

      studio.addEventListener('mouseenter', function () {
        studioHover = true;
      });

      studio.addEventListener('mouseleave', function () {
        studioHover = false;
      });

      if (hasHover) {
        doc.addEventListener('keydown', function (event) {
          if (!studioHover) {
            return;
          }

          if (event.key === 'ArrowRight') {
            go(-1);
          } else if (event.key === 'ArrowLeft') {
            go(1);
          }
        });
      }
    }
  }

  /* ----------------------------------------------------------------------
   * Product carousel — buttons remain clickable; drag starts only on the
   * empty rail surface and only after a real pointer movement.
   * -------------------------------------------------------------------- */
  Array.prototype.forEach.call(doc.querySelectorAll('[data-moon-carousel]'), function (track) {
    var rail = track.closest('.moon-products');
    var rtl = window.getComputedStyle(track).direction === 'rtl';
    var prev = rail && rail.querySelector('[data-moon-carousel-prev]');
    var next = rail && rail.querySelector('[data-moon-carousel-next]');
    var drag = null;
    var suppressClick = false;

    function scrollStep(direction) {
      var amount = Math.max(220, track.clientWidth * 0.82);
      var sign = rtl ? -1 : 1;
      if (typeof track.scrollBy === 'function') {
        track.scrollBy({ left: sign * direction * amount, behavior: reduceMotion ? 'auto' : 'smooth' });
      } else {
        track.scrollLeft += sign * direction * amount;
      }
    }

    if (prev) prev.addEventListener('click', function () { scrollStep(-1); });
    if (next) next.addEventListener('click', function () { scrollStep(1); });

    track.addEventListener('pointerdown', function (event) {
      if (event.pointerType !== 'mouse' || event.button !== 0) return;
      // Never steal pointer events from product links, buttons, inputs or forms.
      if (event.target.closest('a, button, input, select, textarea, label, [role="button"], [data-moon-card]')) return;
      drag = { id: event.pointerId, x: event.clientX, y: event.clientY, start: track.scrollLeft, moved: false };
    });

    track.addEventListener('pointermove', function (event) {
      if (!drag || drag.id !== event.pointerId) return;
      var dx = event.clientX - drag.x;
      var dy = event.clientY - drag.y;
      if (!drag.moved && Math.abs(dx) < 7) return;
      if (!drag.moved && Math.abs(dx) <= Math.abs(dy)) { drag = null; return; }
      drag.moved = true;
      track.classList.add('is-dragging');
      if (track.setPointerCapture && !track.hasPointerCapture(event.pointerId)) {
        try { track.setPointerCapture(event.pointerId); } catch (error) { /* optional */ }
      }
      track.scrollLeft = drag.start - dx;
      event.preventDefault();
    });

    function endDrag(event) {
      if (!drag || (event && drag.id !== event.pointerId)) return;
      if (drag.moved) suppressClick = true;
      drag = null;
      track.classList.remove('is-dragging');
    }
    track.addEventListener('pointerup', endDrag);
    track.addEventListener('pointercancel', endDrag);
    track.addEventListener('lostpointercapture', endDrag);
    track.addEventListener('click', function (event) {
      if (!suppressClick) return;
      suppressClick = false;
      event.preventDefault();
      event.stopPropagation();
    }, true);
  });

  /* ----------------------------------------------------------------------
   * Campaign parallax
   * -------------------------------------------------------------------- */
  var campaign = doc.querySelector('[data-moon-campaign]');

  if (campaign) {
    var campaignImage = campaign.querySelector('.moon-campaign__media');

    onScroll(function () {
      if (!campaignImage || reduceMotion) {
        return;
      }

      var rect = campaign.getBoundingClientRect();
      var viewport = window.innerHeight || 1;
      var progress = clamp((viewport - rect.top) / (viewport + rect.height), 0, 1);

      campaignImage.style.transform = 'translate3d(0,' + (-12 + progress * 24) + '%,0)';
    });
  }

  /* ----------------------------------------------------------------------
   * Scroll story
   * -------------------------------------------------------------------- */
  var story = doc.querySelector('[data-moon-scrollstory]');

  if (story) {
    var scenes = Array.prototype.slice.call(story.querySelectorAll('[data-moon-scene]'));
    var bar = story.querySelector('[data-moon-scene-bar]');
    var storyTitle = story.querySelector('[data-moon-scene-title]');
    var sceneTotal = scenes.length;

    onScroll(function () {
      var rect = story.getBoundingClientRect();
      var distance = story.offsetHeight - (window.innerHeight || 1);
      var progress = clamp(-rect.top / (distance || 1), 0, 1);

      if (bar) {
        bar.style.width = (progress * 100) + '%';
      }

      if (reduceMotion) {
        var active = Math.min(sceneTotal - 1, Math.floor(progress * sceneTotal));
        scenes.forEach(function (scene, index) {
          scene.style.opacity = index === active ? '1' : '0';
        });
        return;
      }

      scenes.forEach(function (scene, index) {
        var start = index / sceneTotal;
        var end = (index + 1) / sceneTotal;
        var stops;
        var outputs;

        if (index === 0) {
          stops = [0, end - 0.04, end + 0.08];
          outputs = [1, 1, 0];
        } else if (index === sceneTotal - 1) {
          stops = [start - 0.08, start + 0.04, 1];
          outputs = [0, 1, 1];
        } else {
          stops = [start - 0.08, start + 0.04, end - 0.04, end + 0.08];
          outputs = [0, 1, 1, 0];
        }

        scene.style.opacity = String(piecewise(progress, stops, outputs));

        var image = scene.querySelector('.moon-scrollstory__img');
        var copy = scene.querySelector('[data-moon-scene-copy]');
        var local = clamp((progress - start) / ((end - start) || 1), 0, 1);

        if (image) {
          image.style.transform = 'scale(' + (1.15 - local * 0.15) + ')';
        }

        if (copy) {
          copy.style.transform = 'translate3d(0,' + piecewise(local, [0, 0.25, 0.85, 1], [60, 0, 0, -40]) + 'px,0)';
        }
      });

      if (storyTitle) {
        storyTitle.style.transform = 'translate3d(' + (10 - progress * 40) + '%,0,0)';
      }
    });
  }

  /* ----------------------------------------------------------------------
   * Testimonials
   * -------------------------------------------------------------------- */
  var testimonials = doc.querySelector('[data-moon-testimonials]');

  if (testimonials) {
    var quotes = Array.prototype.slice.call(testimonials.querySelectorAll('[data-moon-quote]'));
    var dots = Array.prototype.slice.call(testimonials.querySelectorAll('[data-moon-quote-dot]'));
    var quoteIndex = 0;
    var quoteTimer;

    var setQuote = function (index) {
      quoteIndex = (index + quotes.length) % quotes.length;

      quotes.forEach(function (quote, i) {
        quote.classList.toggle('is-active', i === quoteIndex);
      });

      dots.forEach(function (dot, i) {
        dot.classList.toggle('is-active', i === quoteIndex);
      });
    };

    var startQuotes = function () {
      window.clearInterval(quoteTimer);
      quoteTimer = window.setInterval(function () {
        setQuote(quoteIndex + 1);
      }, 6000);
    };

    dots.forEach(function (dot, index) {
      dot.addEventListener('click', function () {
        setQuote(index);
        startQuotes();
      });
    });

    if (!reduceMotion) {
      startQuotes();
    }

    testimonials.addEventListener('mouseenter', function () {
      window.clearInterval(quoteTimer);
    });

    testimonials.addEventListener('mouseleave', function () {
      if (!reduceMotion) {
        startQuotes();
      }
    });
  }
})();
