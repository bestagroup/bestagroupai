import * as THREE from 'three'
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js'

export function create(container){
    const canvas=document.createElement('canvas')
    const context=canvas.getContext('webgl2',{alpha:true,antialias:true,failIfMajorPerformanceCaveat:true})
    if(!context)throw new Error('No accelerated WebGL')
    const renderer=new THREE.WebGLRenderer({canvas,context,alpha:true,antialias:true})
    renderer.setPixelRatio(Math.min(window.devicePixelRatio,1.65))
    renderer.toneMapping=THREE.ACESFilmicToneMapping
    const scene=new THREE.Scene(), camera=new THREE.PerspectiveCamera(33,1,.1,50)
    camera.position.z=6.4
    const environment=new RoomEnvironment()
    const pmrem=new THREE.PMREMGenerator(renderer)
    scene.environment=pmrem.fromScene(environment,0.04).texture
    environment.dispose();pmrem.dispose()
    const metal=new THREE.MeshStandardMaterial({color:0xd9b45c,metalness:.93,roughness:.22})
    const crystal=new THREE.MeshPhysicalMaterial({color:0xf8f5eb,metalness:.08,roughness:.09,transmission:.83,ior:1.55,thickness:.45,clearcoat:1})
    const assembly=new THREE.Group()
    // Vertices follow the outer and inner edges of the two mirrored fins in the brand symbol.
    const map=([x,y])=>new THREE.Vector2((x-39)/34,(54-y)/34)
    for(const mirror of [1,-1]){
        const outline=new THREE.Shape([[0,1],[56,1],[78,53],[22,53],[16,39]].map(map))
        outline.holes.push(new THREE.Path([[6,5],[42,37],[74,50],[47,17]].map(map)))
        const mesh=new THREE.Mesh(new THREE.ExtrudeGeometry(outline,{depth:.38,bevelSize:.018,bevelThickness:.025,bevelSegments:4}),[metal,crystal])
        mesh.position.z=-.19; mesh.scale.y=mirror
        assembly.add(mesh)
    }
    scene.add(assembly)
    for(const [x,y,z,c,power] of [[4,3,4,0xffffff,3],[-4,-3,4,0xffddb4,3],[-2,5,-4,0xffebc3,5]]){
        const light=new THREE.DirectionalLight(c,power)
        light.position.set(x,y,z);scene.add(light)
    }
    container.append(canvas)
    let active=false, frame, x=0, y=0
    const paint=()=>{
        if(!active)return
        const t=performance.now()/1000
        assembly.rotation.set(.1*Math.cos(t*.8)+y,.32*Math.sin(t*.62)+x,.025*Math.sin(t))
        renderer.render(scene,camera)
        frame=requestAnimationFrame(paint)
    }
    const resize=()=>{
        camera.aspect=container.clientWidth/Math.max(1,container.clientHeight)
        camera.updateProjectionMatrix();renderer.setSize(container.clientWidth,container.clientHeight,false)
    }
    new ResizeObserver(resize).observe(container)
    canvas.addEventListener('pointermove',e=>{x=(e.offsetX/canvas.clientWidth-.5)*1.2;y=(e.offsetY/canvas.clientHeight-.5)*.8})
    canvas.addEventListener('pointerleave',()=>{x=0;y=0})
    const set=on=>{
        cancelAnimationFrame(frame);active=on
        container.classList.toggle('interactive',on)
        if(on){resize();paint()}
    }
    canvas.addEventListener('webglcontextlost',()=>set(false))
    return {set}
}
